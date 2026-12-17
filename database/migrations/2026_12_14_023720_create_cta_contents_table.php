<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cta_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();

            $table->string('heading', 180);
            $table->text('description');
            $table->string('button_label', 100);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cta_contents');
    }
};