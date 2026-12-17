<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreContactMessageRequest;
use App\Services\ContactMessageService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class ContactMessageController extends Controller
{
    public function __construct(
        private readonly ContactMessageService $contactMessageService
    ) {
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        try {
            $this->contactMessageService->store($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Pesan gagal dikirim. Silakan coba kembali.');
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Pesan berhasil dikirim. Tim kami akan menghubungi Anda melalui WhatsApp.');
    }
}