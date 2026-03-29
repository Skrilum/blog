<?php

namespace App\Http\Controllers;

use App\Jobs\UpdateRandomExperience;
use App\Models\User;
use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function index()
    {
        // Берём пользователя с id = 1
        $user = User::find(1);
        if (!$user) {
            $user = User::factory()->create(['id' => 1, 'experience' => 0]);
        }

        return view('demo', ['user' => $user]);
    }

    public function update()
    {
        // Запускаем задачу с задержкой 5 секунд
        UpdateRandomExperience::dispatch(1)->delay(now()->addSeconds(5));

        return response()->json(['message' => 'Задача на обновление опыта запущена. Обновите страницу через 6 секунд.']);
    }
}
