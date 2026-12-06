<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slopes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Валле-Бланш
            $table->string('level'); // green, blue, red, black
            $table->string('length_km'); // 22 км
            $table->text('description')->nullable();
            $table->boolean('is_open')->default(true); // Открыта/Закрыта
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slopes');
    }
};