<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class DemoFiveSeeder extends Seeder
{
    public function run(): void
    {
        Lesson::create(['name' => 'Eloquent ORM']);
        Lesson::create(['name' => 'Маршруты и представления']);
        Lesson::create(['name' => 'Контроллеры']);
        Lesson::create(['name' => 'Dependency Injection']);
        Lesson::create(['name' => 'Авторизация и аутентификация']);
    }
}
