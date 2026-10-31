<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_package_id')->constrained('wedding_packages')->cascadeOnDelete();
            $table->string('category'); // makeUp, dekorasi, tenda, dokumentasi
            $table->string('item_name');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_package_items');
    }
};
