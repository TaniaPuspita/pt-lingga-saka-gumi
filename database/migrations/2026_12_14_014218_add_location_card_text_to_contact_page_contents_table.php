<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_page_contents', function (Blueprint $table): void {
            $table->string('location_company_name', 150)->nullable();
            $table->string('location_address_label', 100)->nullable();
            $table->string('location_maps_label', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contact_page_contents', function (Blueprint $table): void {
            $table->dropColumn([
                'location_company_name',
                'location_address_label',
                'location_maps_label',
            ]);
        });
    }
};