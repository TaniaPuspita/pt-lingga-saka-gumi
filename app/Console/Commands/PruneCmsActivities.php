<?php

namespace App\Console\Commands;

use App\Models\CmsActivity;
use Illuminate\Console\Command;

class PruneCmsActivities extends Command
{
    protected $signature = 'cms-activities:prune';

    protected $description = 'Hapus riwayat aktivitas CMS yang berusia lebih dari 12 bulan';

    public function handle(): int
    {
        $deletedCount = CmsActivity::query()
            ->where('created_at', '<', now()->subMonths(12))
            ->delete();

        $this->info("Berhasil menghapus {$deletedCount} aktivitas lama.");

        return self::SUCCESS;
    }
}