<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('email'); // Email клиента (пока без сложной связи с users)
            $table->string('item_name'); // Что заказали
            $table->decimal('price', 10, 2); // Сумма
            $table->date('booking_date')->nullable(); // Дата начала
            $table->string('status')->default('В обработке'); // Статус заказа
            $table->foreignId('equipment_id')->nullable()->constrained('equipment')->nullOnDelete();
            $table->foreignId('model_id')->nullable()->constrained('equipment_models')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};