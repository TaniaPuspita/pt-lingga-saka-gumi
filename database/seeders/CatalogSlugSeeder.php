<?php

namespace Database\Seeders;

use App\Models\BerandaProduct;
use App\Models\BerandaService;
use Illuminate\Database\Seeder;

class CatalogSlugSeeder extends Seeder
{
    public function run(): void
    {
        $productSlugs = [
            1 => 'tekstil-bahan-konveksi',
            2 => 'bahan-konstruksi',
            3 => 'peralatan-masak-dapur',
            4 => 'komputer-perlengkapan',
            5 => 'suku-cadang-elektronik',
            6 => 'mesin-kantor-industri',
        ];

        foreach ($productSlugs as $sortOrder => $slug) {
            BerandaProduct::query()
                ->where('sort_order', $sortOrder)
                ->whereNull('slug')
                ->orderBy('id')
                ->first()
                ?->update(['slug' => $slug]);
        }

        $serviceSlugs = [
            1 => 'konveksi-pakaian',
            2 => 'konstruksi-gedung',
            3 => 'reparasi-komputer',
        ];

        foreach ($serviceSlugs as $sortOrder => $slug) {
            BerandaService::query()
                ->where('sort_order', $sortOrder)
                ->whereNull('slug')
                ->orderBy('id')
                ->first()
                ?->update(['slug' => $slug]);
        }
    }
}