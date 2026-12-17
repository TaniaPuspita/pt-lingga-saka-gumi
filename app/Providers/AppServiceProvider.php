<?php

namespace App\Providers;

use App\Services\NavbarContentService;
use App\View\Composers\AdminCatalogNavigationComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', AdminCatalogNavigationComposer::class);

        View::composer('components.web.header', function ($view): void {
            $view->with(
                'navbarContent',
                app(NavbarContentService::class)->getForEditing()
            );
        });
    }
}