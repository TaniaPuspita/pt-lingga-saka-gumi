<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ContactMessageTemplate;
use App\Services\CmsActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactMessageInboxController extends Controller
{
    public function __construct(
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function index(): View
    {
        $messages = ContactMessage::query()
            ->latest()
            ->paginate(10);

        $totalMessages = ContactMessage::query()->count();

        $unreadMessages = ContactMessage::query()
            ->where('is_read', false)
            ->count();

        return view('admin.contact-messages.index', compact(
            'messages',
            'totalMessages',
            'unreadMessages',
        ));
    }

    public function show(ContactMessage $contactMessage): View
    {
        if (! $contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            $this->cmsActivityLogger->log(
                'Komunikasi',
                'Dibaca',
                'Pesan masuk ditandai sudah dibaca.'
            );
        }

        $template = ContactMessageTemplate::query()
            ->where('is_default', true)
            ->firstOrFail();

        return view('admin.contact-messages.show', compact(
            'contactMessage',
            'template',
        ));
    }

    public function markUnread(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->update([
            'is_read' => false,
            'read_at' => null,
        ]);

        $this->cmsActivityLogger->log(
            'Komunikasi',
            'Diperbarui',
            'Status pesan masuk diubah menjadi belum dibaca.'
        );

        return back()->with('success', 'Pesan ditandai belum dibaca.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        $this->cmsActivityLogger->log(
            'Komunikasi',
            'Dihapus',
            'Pesan masuk dihapus dari CMS.'
        );

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }

    public function saveReply(
        Request $request,
        ContactMessage $contactMessage
    ): RedirectResponse {
        $validated = $request->validate([
            'reply_message' => ['required', 'string', 'max:5000'],
        ]);

        $contactMessage->update([
            'reply_message' => $validated['reply_message'],
        ]);

        $this->cmsActivityLogger->log(
            'Komunikasi',
            'Disiapkan',
            'Draf balasan WhatsApp untuk pesan masuk berhasil disimpan.'
        );

        return redirect()
            ->route('admin.contact-messages.show', $contactMessage)
            ->with('success', 'Teks balasan berhasil disimpan. Periksa dan kirim melalui WhatsApp.');
    }

    public function markReplied(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->update([
            'replied_at' => now(),
        ]);

        $this->cmsActivityLogger->log(
            'Komunikasi',
            'Diperbarui',
            'Pesan masuk ditandai sudah dibalas.'
        );

        return redirect()
            ->route('admin.contact-messages.show', $contactMessage)
            ->with('success', 'Pesan ditandai sudah dibalas.');
    }
}