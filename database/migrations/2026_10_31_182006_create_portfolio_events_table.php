<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // Corporate, Konser & Festival, Pensi, Private Party
            $table->string('status')->default('Sukses Terlaksana');
            $table->string('location');
            $table->string('image');
            $table->date('event_date')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_events');
    }
};
