<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beranda_contents', function (Blueprint $table): void {
            $table->string('commitment_heading', 120)
                ->default('Komitmen Kami');

            $table->string('commitment_item_one', 80)
                ->default('Responsif');

            $table->string('commitment_item_two', 80)
                ->default('Fleksibel');

            $table->string('commitment_item_three', 80)
                ->default('Berorientasi solusi');
        });
    }

    public function down(): void
    {
        Schema::table('beranda_contents', function (Blueprint $table): void {
            $table->dropColumn([
                'commitment_heading',
                'commitment_item_one',
                'commitment_item_two',
                'commitment_item_three',
            ]);
        });
    }
};