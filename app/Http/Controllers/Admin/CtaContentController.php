<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCtaContentRequest;
use App\Services\CmsActivityLogger;
use App\Services\CtaContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class CtaContentController extends Controller
{
    public function __construct(
        private readonly CtaContentService $ctaContentService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): View
    {
        return view('admin.cta.edit', [
            'content' => $this->ctaContentService->getForEditing(),
        ]);
    }

    public function update(UpdateCtaContentRequest $request): RedirectResponse
    {
        try {
            $this->ctaContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Konten CTA gagal disimpan.');
        }

        $this->cmsActivityLogger->log(
            'CTA',
            'Diperbarui',
            'Konten CTA berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.cta.edit')
            ->with('success', 'Konten CTA berhasil disimpan.');
    }
}