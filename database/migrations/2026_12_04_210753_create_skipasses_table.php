<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skipasses', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // day, multi, family...
            $table->string('type_name'); // Дневной, Семейный...
            $table->string('name'); // Название ски-пасса
            $table->text('description')->nullable();
            $table->decimal('base_price', 10, 2); // Базовая цена
            $table->boolean('has_instructor')->default(false);
            $table->boolean('is_family')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skipasses');
    }
};