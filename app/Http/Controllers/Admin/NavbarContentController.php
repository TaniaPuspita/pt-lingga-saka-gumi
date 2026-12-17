<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateNavbarContentRequest;
use App\Services\CmsActivityLogger;
use App\Services\NavbarContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class NavbarContentController extends Controller
{
    public function __construct(
        private readonly NavbarContentService $navbarContentService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): View
    {
        return view('admin.navbar.edit', [
            'content' => $this->navbarContentService->getForEditing(),
        ]);
    }

    public function update(UpdateNavbarContentRequest $request): RedirectResponse
    {
        try {
            $this->navbarContentService->update(
                $request->safe()->except('logo'),
                $request->file('logo')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Pengaturan Navbar gagal disimpan.');
        }

        $this->cmsActivityLogger->log(
            'Navbar',
            'Diperbarui',
            'Pengaturan Navbar berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.navbar.edit')
            ->with('success', 'Pengaturan Navbar berhasil disimpan.');
    }
}