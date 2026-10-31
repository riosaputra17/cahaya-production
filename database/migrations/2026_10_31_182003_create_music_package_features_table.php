<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_package_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_package_id')->constrained('music_packages')->cascadeOnDelete();
            $table->string('feature_name');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_package_features');
    }
};
