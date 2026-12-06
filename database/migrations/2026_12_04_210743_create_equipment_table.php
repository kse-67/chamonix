<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Название (Горные лыжи)
            $table->text('description')->nullable(); // Описание
            $table->decimal('price_per_day', 8, 2); // Цена за день
            $table->string('image_url')->nullable(); // Путь к картинке
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};