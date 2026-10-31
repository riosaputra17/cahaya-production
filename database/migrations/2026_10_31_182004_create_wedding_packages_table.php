<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Silver Package"
            $table->string('price_display'); // e.g. "Rp 20 Juta"
            $table->string('bg_image');
            $table->json('summary_points')->nullable(); // Array of short bullets for card front
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_packages');
    }
};
