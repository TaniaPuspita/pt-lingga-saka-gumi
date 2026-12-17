<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessageTemplate;
use App\Services\CmsActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactMessageTemplateController extends Controller
{
    public function __construct(
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): View
    {
        $template = ContactMessageTemplate::query()
            ->where('is_default', true)
            ->firstOrFail();

        return view('admin.contact-message-templates.edit', compact('template'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        $template = ContactMessageTemplate::query()
            ->where('is_default', true)
            ->firstOrFail();

        $template->update($validated);

        $this->cmsActivityLogger->log(
            'Komunikasi',
            'Diperbarui',
            'Template balasan WhatsApp berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.contact-message-templates.edit')
            ->with('success', 'Template balasan WhatsApp berhasil diperbarui.');
    }
}