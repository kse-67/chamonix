<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_models', function (Blueprint $table) {
            $table->id();
            // Связь с таблицей equipment (при удалении экипировки удалятся и модели)
            $table->foreignId('equipment_id')->constrained('equipment')->onDelete('cascade');
            $table->string('name'); // Atomic Redster
            $table->string('description')->nullable(); // Спортивные
            $table->string('image_url')->nullable();
            $table->integer('total_qty')->default(0); // Всего единиц
            $table->integer('rented_qty')->default(0); // В аренде
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_models');
    }
};