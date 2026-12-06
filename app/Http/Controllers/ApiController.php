<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ApiController extends Controller
{
    // 1. Ски-пассы
    public function getSkipasses()
    {
        $data = DB::table('skipasses')->get();
        return response()->json($data, 200, ['Content-Type' => 'application/json;charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

    // 2. Экипировка
    public function getEquipment()
    {
        $equipment = DB::table('equipment')->get();
        foreach ($equipment as $item) {
            $item->models = DB::table('equipment_models')->where('equipment_id', $item->id)->get();
        }
        return response()->json($equipment, 200, ['Content-Type' => 'application/json;charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

    // 3. Склоны
    public function getSlopes()
    {
        $data = DB::table('slopes')->get();
        return response()->json($data, 200, ['Content-Type' => 'application/json;charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

    // 4. Сохранение заказа
    public function saveBooking(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'item_name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        DB::table('bookings')->insert([
            'email' => $request->email,
            'item_name' => $request->item_name,
            'price' => $request->price,
            'booking_date' => $request->booking_date ? date('Y-m-d', strtotime($request->booking_date)) : null,
            'status' => 'В обработке',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Заказ сохранен'], 200);
    }

    // 5. Регистрация
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        // Создаем пользователя, ОБЯЗАТЕЛЬНО указываем роль (по умолчанию 'client')
        $user = User::create([
            'name' => $request->name, 
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client' 
        ]);

        // Авторизуем пользователя сразу после регистрации (создаем сессию)
        Auth::login($user);

        return response()->json([
            'message' => 'Успешно', 
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role // <-- ОТДАЕМ РОЛЬ
            ]
        ], 200);
    }

    // 6. Вход
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Стандартный вход Laravel (создает сессию)
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            return response()->json([
                'message' => 'Успешно', 
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role 
                ]
            ], 200);
        }

        return response()->json(['message' => 'Неверный email или пароль'], 401);
    }

    // 7. Все заказы (админка)
    public function getBookings()
    {
        $data = DB::table('bookings')->orderBy('created_at', 'desc')->get();
        return response()->json($data, 200, ['Content-Type' => 'application/json;charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

    // 8. Заказы пользователя (кабинет)
    public function getUserBookings(Request $request)
    {
        $email = $request->query('email');
        $data = DB::table('bookings')->where('email', $email)->orderBy('created_at', 'desc')->get();
        return response()->json($data, 200, ['Content-Type' => 'application/json;charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

    // 9. Смена статуса заказа (админка)
    public function updateBookingStatus(Request $request, $id)
    {
        DB::table('bookings')->where('id', $id)->update(['status' => $request->status]);
        return response()->json(['message' => 'Статус обновлен']);
    }

    // 10. Оплата заказов
    public function payBookings(Request $request)
    {
        DB::table('bookings')
            ->where('email', $request->email)
            ->where('status', 'В обработке')
            ->update(['status' => 'Оплачен']);

        return response()->json(['message' => 'Оплата успешна']);
    }

    // 11. Добавление экипировки (админка)
    public function addEquipment(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'total' => 'required|integer',
        ]);

        $equipmentId = DB::table('equipment')->insertGetId([
            'name' => $request->name,
            'description' => $request->desc ?? 'Без описания',
            'price_per_day' => $request->price,
            'image_url' => $request->img ?? '/pic/placeholder.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('equipment_models')->insert([
            'equipment_id' => $equipmentId,
            'name' => 'Стандартная комплектация',
            'description' => 'Базовая модель',
            'total_qty' => $request->total,
            'rented_qty' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Экипировка добавлена']);
    }

    // 12. Обновление статусов склонов (админка)
    public function updateSlopes(Request $request)
    {
        $slopes = $request->slopes;

        foreach ($slopes as $slope) {
            DB::table('slopes')->where('id', $slope['id'])->update(['is_open' => $slope['is_open']]);
        }

        return response()->json(['message' => 'Статусы склонов обновлены']);
    }
}