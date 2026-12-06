<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. СКИ-ПАССЫ
        DB::table('skipasses')->insert([
            ['type'=>'day', 'type_name'=>'Дневной', 'name'=>'Ски-пасс «Дневной»', 'description'=>'Неограниченный доступ на 1 день', 'base_price'=>2500, 'has_instructor'=>false, 'is_family'=>false],
            ['type'=>'multi', 'type_name'=>'Многодневный', 'name'=>'Ски-пасс на 3 дня', 'description'=>'Выгодный абонемент на 3 дня', 'base_price'=>6500, 'has_instructor'=>false, 'is_family'=>false],
            ['type'=>'multi', 'type_name'=>'Многодневный', 'name'=>'Ски-пасс на 5 дней', 'description'=>'Максимум катания', 'base_price'=>10000, 'has_instructor'=>false, 'is_family'=>false],
            ['type'=>'instructor', 'type_name'=>'С инструктором', 'name'=>'Ски-пасс 3 дня + Инструктор', 'description'=>'2 персональных занятия', 'base_price'=>12000, 'has_instructor'=>true, 'is_family'=>false],
            ['type'=>'family', 'type_name'=>'Семейный', 'name'=>'Семейный ски-пасс', 'description'=>'2 взрослых + 2 ребенка', 'base_price'=>18000, 'has_instructor'=>false, 'is_family'=>true],
            ['type'=>'season', 'type_name'=>'Сезонный', 'name'=>'Сезонный ски-пасс', 'description'=>'Безлимитный доступ на сезон', 'base_price'=>35000, 'has_instructor'=>false, 'is_family'=>false],
            ['type'=>'day', 'type_name'=>'Дневной', 'name'=>'Вечерний ски-пасс', 'description'=>'С 17:00 до 22:00', 'base_price'=>1200, 'has_instructor'=>false, 'is_family'=>false],
            ['type'=>'special', 'type_name'=>'Специальный', 'name'=>'Ски-пасс выходного дня', 'description'=>'Суббота и воскресенье', 'base_price'=>4000, 'has_instructor'=>false, 'is_family'=>false],
        ]);

        // 2. ЭКИПИРОВКА
        DB::table('equipment')->insert([
            ['name'=>'Горные лыжи (взрослые)', 'description'=>'Лыжи Atomic, ботинки, палки', 'price_per_day'=>1500, 'image_url'=>'/pic/ekip1.png'],
            ['name'=>'Сноуборд', 'description'=>'Burton, ботинки, крепления', 'price_per_day'=>1200, 'image_url'=>'/pic/ekip2.png'],
            ['name'=>'Шлем и защита', 'description'=>'Шлем POC, наколенники', 'price_per_day'=>500, 'image_url'=>'/pic/ekip4.png'],
            ['name'=>'Детский комплект', 'description'=>'Для детей 4-12 лет', 'price_per_day'=>900, 'image_url'=>'/pic/ekip3.png'],
        ]);

        // 3. МОДЕЛИ ЭКИПИРОВКИ
        DB::table('equipment_models')->insert([
            ['equipment_id'=>1, 'name'=>'Atomic Redster', 'description'=>'Спортивные', 'total_qty'=>5, 'rented_qty'=>0],
            ['equipment_id'=>1, 'name'=>'Rossignol Hero', 'description'=>'Универсальные', 'total_qty'=>5, 'rented_qty'=>0],
            ['equipment_id'=>2, 'name'=>'Burton Custom', 'description'=>'All-mountain', 'total_qty'=>4, 'rented_qty'=>0],
            ['equipment_id'=>2, 'name'=>'Jones Mountain', 'description'=>'Фрирайд', 'total_qty'=>4, 'rented_qty'=>0],
            ['equipment_id'=>3, 'name'=>'POC Obex', 'description'=>'Легкий', 'total_qty'=>8, 'rented_qty'=>0],
            ['equipment_id'=>3, 'name'=>'Smith Vantage', 'description'=>'С MIPS', 'total_qty'=>8, 'rented_qty'=>0],
            ['equipment_id'=>4, 'name'=>'Rossignol Kids', 'description'=>'4-6 лет', 'total_qty'=>3, 'rented_qty'=>0],
            ['equipment_id'=>4, 'name'=>'Atomic Child', 'description'=>'7-9 лет', 'total_qty'=>3, 'rented_qty'=>0],
        ]);

        // 4. СКЛОНЫ
        DB::table('slopes')->insert([
            ['name'=>'Валле-Бланш', 'level'=>'black', 'length_km'=>'22 км', 'description'=>'Экстрим-спуск по леднику', 'is_open'=>true],
            ['name'=>'Бревен-Флежер', 'level'=>'red', 'length_km'=>'14 км', 'description'=>'Красные и синие трассы', 'is_open'=>true],
            ['name'=>'Ле-Тур', 'level'=>'blue', 'length_km'=>'12 км', 'description'=>'Для начинающих', 'is_open'=>true],
            ['name'=>'Валорсин', 'level'=>'green', 'length_km'=>'8 км', 'description'=>'Для детей', 'is_open'=>true],
            ['name'=>'Гран-Монте', 'level'=>'black', 'length_km'=>'18 км', 'description'=>'Закрыта из-за лавин', 'is_open'=>false],
            ['name'=>'Мер-де-Глас', 'level'=>'black', 'length_km'=>'25 км', 'description'=>'Спуск по леднику', 'is_open'=>true],
        ]);
    }
}