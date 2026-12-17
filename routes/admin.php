<?php

use App\Http\Controllers\Admin\NavbarContentController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AboutMissionController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\BerandaProductController;
use App\Http\Controllers\Admin\BerandaServiceController;
use App\Http\Controllers\Admin\CatalogProductController;
use App\Http\Controllers\Admin\CatalogServiceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryContentController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\ProductServiceContentController;
use App\Http\Controllers\Admin\ContactPageContentController;
use App\Http\Controllers\Admin\CtaContentController;
use App\Http\Controllers\Admin\FooterContentController;
use App\Http\Controllers\Admin\ContactMessageInboxController;
use App\Http\Controllers\Admin\ContactMessageTemplateController;
use App\Http\Controllers\Admin\CmsActivityController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)
            ->name('dashboard');

        Route::get('/aktivitas', [CmsActivityController::class, 'index'])
            ->name('cms-activities.index');

        /*
        |--------------------------------------------------------------------------
        | Beranda
        |--------------------------------------------------------------------------
        */
        Route::get('/beranda', [BerandaController::class, 'edit'])
            ->name('beranda.edit');

        Route::put('/beranda', [BerandaController::class, 'update'])
            ->name('beranda.update');

        Route::get('/beranda/{section}', [BerandaController::class, 'editSection'])
            ->whereIn('section', [
                'hero',
                'komitmen',
                'tentang-kami',
                'produk',
                'layanan',
                'galeri',
            ])
            ->name('beranda.sections.edit');

        Route::put('/beranda/{section}', [BerandaController::class, 'updateSection'])
            ->whereIn('section', [
                'hero',
                'komitmen',
                'tentang-kami',
                'produk',
                'layanan',
                'galeri',
            ])
            ->name('beranda.sections.update');

        Route::prefix('beranda/produk/kartu')
            ->name('beranda.products.')
            ->group(function (): void {
                Route::get('/', [BerandaProductController::class, 'index'])
                    ->name('index');

                Route::get('/create', [BerandaProductController::class, 'create'])
                    ->name('create');

                Route::post('/', [BerandaProductController::class, 'store'])
                    ->name('store');

                Route::get('/{product}/edit', [BerandaProductController::class, 'edit'])
                    ->name('edit');

                Route::put('/{product}', [BerandaProductController::class, 'update'])
                    ->name('update');

                Route::delete('/{product}', [BerandaProductController::class, 'destroy'])
                    ->name('destroy');
            });

        Route::post('/beranda/layanan/kartu', [BerandaServiceController::class, 'store'])
            ->name('beranda.services.store');

        Route::put('/beranda/layanan/kartu/{service}', [BerandaServiceController::class, 'update'])
            ->name('beranda.services.update');

        Route::delete('/beranda/layanan/kartu/{service}', [BerandaServiceController::class, 'destroy'])
            ->name('beranda.services.destroy');

        /*
        |--------------------------------------------------------------------------
        | Tentang Kami
        |--------------------------------------------------------------------------
        */
        Route::get('/tentang-kami/{section}', [AboutController::class, 'editSection'])
            ->whereIn('section', [
                'hero',
                'profil-perusahaan',
                'informasi-utama',
                'visi-misi',
            ])
            ->name('about.sections.edit');

        Route::put('/tentang-kami/{section}', [AboutController::class, 'updateSection'])
            ->whereIn('section', [
                'hero',
                'profil-perusahaan',
                'informasi-utama',
                'visi-misi',
            ])
            ->name('about.sections.update');

        Route::post('/tentang-kami/misi', [AboutMissionController::class, 'store'])
            ->name('about.missions.store');

        Route::put('/tentang-kami/misi/{mission}', [AboutMissionController::class, 'update'])
            ->name('about.missions.update');

        Route::delete('/tentang-kami/misi/{mission}', [AboutMissionController::class, 'destroy'])
            ->name('about.missions.destroy');

        /*
        |--------------------------------------------------------------------------
        | Halaman Produk & Layanan
        |--------------------------------------------------------------------------
        */
        Route::get('/produk-layanan', [ProductServiceContentController::class, 'edit'])
            ->name('product-service.edit');

        Route::put('/produk-layanan', [ProductServiceContentController::class, 'update'])
            ->name('product-service.update');

        Route::put('/produk-layanan/{section}', [ProductServiceContentController::class, 'update'])
            ->whereIn('section', ['produk', 'layanan'])
            ->name('product-service.sections.update');

        /*
        |--------------------------------------------------------------------------
        | CRUD Kartu Produk
        |--------------------------------------------------------------------------
        */
        Route::prefix('produk-layanan/produk')
            ->name('product-service.products.')
            ->group(function (): void {
                Route::get('/', [CatalogProductController::class, 'index'])
                    ->name('index');

                Route::get('/create', [CatalogProductController::class, 'create'])
                    ->name('create');

                Route::post('/', [CatalogProductController::class, 'store'])
                    ->name('store');

                Route::get('/{product}/edit', [CatalogProductController::class, 'edit'])
                    ->name('edit');

                Route::put('/{product}', [CatalogProductController::class, 'update'])
                    ->name('update');

                Route::delete('/{product}', [CatalogProductController::class, 'destroy'])
                    ->name('destroy');

                Route::get('/{slug}/detail/{section}', [CatalogProductController::class, 'editDetail'])
                    ->whereIn('section', [
                        'hero',
                        'ringkasan',
                        'tentang-kategori',
                        'keunggulan',
                        'informasi-produk',
                    ])
                    ->name('details.edit');

                Route::put('/{slug}/detail/{section}', [CatalogProductController::class, 'updateDetail'])
                    ->whereIn('section', [
                        'hero',
                        'ringkasan',
                        'tentang-kategori',
                        'keunggulan',
                        'informasi-produk',
                    ])
                    ->name('details.update');
            });

        /*
        |--------------------------------------------------------------------------
        | CRUD Kartu Layanan
        |--------------------------------------------------------------------------
        */
        Route::prefix('produk-layanan/layanan')
            ->name('product-service.services.')
            ->group(function (): void {
                Route::get('/', [CatalogServiceController::class, 'index'])
                    ->name('index');

                Route::get('/create', [CatalogServiceController::class, 'create'])
                    ->name('create');

                Route::post('/', [CatalogServiceController::class, 'store'])
                    ->name('store');

                Route::get('/{service}/edit', [CatalogServiceController::class, 'edit'])
                    ->name('edit');

                Route::put('/{service}', [CatalogServiceController::class, 'update'])
                    ->name('update');

                Route::delete('/{service}', [CatalogServiceController::class, 'destroy'])
                    ->name('destroy');

                Route::get('/{slug}/detail/{section}', [CatalogServiceController::class, 'editDetail'])
                    ->whereIn('section', [
                        'hero',
                        'ringkasan',
                        'tentang-layanan',
                        'informasi-layanan',
                        'alur-layanan',
                    ])
                    ->name('details.edit');

                Route::put('/{slug}/detail/{section}', [CatalogServiceController::class, 'updateDetail'])
                    ->whereIn('section', [
                        'hero',
                        'ringkasan',
                        'tentang-layanan',
                        'informasi-layanan',
                        'alur-layanan',
                    ])
                    ->name('details.update');
            });

        /*
        |--------------------------------------------------------------------------
        | Galeri
        |--------------------------------------------------------------------------
        */
        Route::get('/galeri/hero', [GalleryContentController::class, 'edit'])
            ->name('gallery.hero.edit');

        Route::put('/galeri/teks', [GalleryContentController::class, 'updateSectionText'])
            ->name('gallery.text.update');

        Route::put('/galeri/hero', [GalleryContentController::class, 'update'])
            ->name('gallery.hero.update');

        Route::prefix('galeri/foto')
            ->name('gallery.photos.')
            ->group(function (): void {
                Route::get('/', [GalleryPhotoController::class, 'index'])
                    ->name('index');

                Route::get('/create', [GalleryPhotoController::class, 'create'])
                    ->name('create');

                Route::post('/', [GalleryPhotoController::class, 'store'])
                    ->name('store');

                Route::get('/{photo}/edit', [GalleryPhotoController::class, 'edit'])
                    ->name('edit');

                Route::put('/{photo}', [GalleryPhotoController::class, 'update'])
                    ->name('update');

                Route::delete('/{photo}', [GalleryPhotoController::class, 'destroy'])
                    ->name('destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Kontak
        |--------------------------------------------------------------------------
        */
        Route::get('/kontak', [ContactPageContentController::class, 'edit'])
            ->name('contact.edit');

        Route::get('/kontak/{section}', [ContactPageContentController::class, 'editSection'])
            ->whereIn('section', [
                'hero',
                'informasi-kontak',
                'maps',
            ])
            ->name('contact.sections.edit');

        Route::put('/kontak/{section}', [ContactPageContentController::class, 'updateSection'])
            ->whereIn('section', [
                'hero',
                'informasi-kontak',
                'maps',
            ])
            ->name('contact.sections.update');

        /*
        |--------------------------------------------------------------------------
        | Komponen CTA
        |--------------------------------------------------------------------------
        */
        Route::get('/cta', [CtaContentController::class, 'edit'])
            ->name('cta.edit');

        Route::put('/cta', [CtaContentController::class, 'update'])
            ->name('cta.update');

        /*
        |--------------------------------------------------------------------------
        | Komponen Footer
        |--------------------------------------------------------------------------
        */
        Route::get('/footer', [FooterContentController::class, 'edit'])
            ->name('footer.edit');

        Route::put('/footer', [FooterContentController::class, 'update'])
            ->name('footer.update');


        /*
        |--------------------------------------------------------------------------
        | Navbar
        |--------------------------------------------------------------------------
        */
        Route::get('/navbar', [NavbarContentController::class, 'edit'])
            ->name('navbar.edit');

        Route::put('/navbar', [NavbarContentController::class, 'update'])
            ->name('navbar.update');

        /*
        |--------------------------------------------------------------------------
        | Pesan Masuk
        |--------------------------------------------------------------------------
        */

        Route::get('/pesan-masuk/template', [ContactMessageTemplateController::class, 'edit'])
            ->name('contact-message-templates.edit');

        Route::put('/pesan-masuk/template', [ContactMessageTemplateController::class, 'update'])
            ->name('contact-message-templates.update');


        Route::patch('/pesan-masuk/{contactMessage}/sudah-dibalas', [ContactMessageInboxController::class, 'markReplied'])
            ->name('contact-messages.replied');
        Route::get('/pesan-masuk', [ContactMessageInboxController::class, 'index'])
            ->name('contact-messages.index');
        Route::get('/pesan-masuk/{contactMessage}', [ContactMessageInboxController::class, 'show'])
            ->name('contact-messages.show');

        Route::patch('/pesan-masuk/{contactMessage}/belum-dibaca', [ContactMessageInboxController::class, 'markUnread'])
            ->name('contact-messages.unread');
        Route::delete('/pesan-masuk/{contactMessage}', [ContactMessageInboxController::class, 'destroy'])
            ->name('contact-messages.destroy');
        Route::put('/pesan-masuk/{contactMessage}/balasan', [ContactMessageInboxController::class, 'saveReply'])
            ->name('contact-messages.reply');
    });
