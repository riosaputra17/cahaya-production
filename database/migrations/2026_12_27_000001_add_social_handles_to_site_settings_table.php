<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('whatsapp_handle', 100)->nullable()->after('admin_whatsapp_number');
            $table->string('instagram_handle', 100)->nullable()->after('instagram_url');
            $table->string('tiktok_handle', 100)->nullable()->after('tiktok_url');
            $table->string('youtube_handle', 100)->nullable()->after('youtube_url');
            $table->string('facebook_handle', 100)->nullable()->after('facebook_url');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_handle',
                'instagram_handle',
                'tiktok_handle',
                'youtube_handle',
                'facebook_handle',
            ]);
        });
    }
};
