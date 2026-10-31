<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('admin_whatsapp_number')->default('6281234567890');
            $table->text('default_whatsapp_message')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('basecamp_location')->default('Bekasi - Cikarang, Jawa Barat');
            $table->string('operational_hours')->default('Setiap Hari: 08.00 - 22.00 WIB');
            $table->string('specialization_text')->default('Music, Sound, Wedding & Event Organizer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
