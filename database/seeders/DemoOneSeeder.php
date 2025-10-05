<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class DemoOneSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = [
            [
                'id' => 1,
                'name' => 'Александр Пряхин',
                'avatar' => 'https://cdn.otus.ru/media/public/e3/cb/e3cb0e59ca7e44d4ab6ee5be32ad794d.jpg'
            ],
            [
                'id' => 2,
                'name' => 'Михаил Каморин',
                'avatar' => 'https://cdn.otus.ru/media/public/e3/6a/e36afa1585dd49b1b46fa44a139a072e.jpg'
            ],
            [
                'id' => 3,
                'name' => 'Илья Нуруллин',
                'avatar' => 'https://cdn.otus.ru/media/public/e5/fb/e5fba40e67f84e57a11fedcfe4804d1e.png'
            ],
            [
                'id' => 4,
                'name' => 'Олег Мельник',
                'avatar' => 'https://cdn.otus.ru/media/public/7e/d0/7ed06f4097ac4a8aadbd2bc061b50f3e.jpg'
            ],
            [
                'id' => 5,
                'name' => 'Дмитрий Кириллов',
                'avatar' => 'https://cdn.otus.ru/media/public/72/91/72913dfb388848e2b687bc42773d700a.jpg'
            ],
            [
                'id' => 6,
                'name' => 'Семен Русин',
                'avatar' => 'https://cdn.otus.ru/media/public/b5/6e/b56e2335b7324ab8b9894fd75db993ca.jpeg'
            ],
            [
                'id' => 7,
                'name' => 'Петр Бережков',
                'avatar' => 'https://cdn.otus.ru/media/public/37/15/37158a1a53e54ee0b04dcb59e1defa97.png'
            ]
        ];

        $courses = [
            [
                'id' => 1,
                'title' => 'PHP Developer Pro',
                'instructor_ids' => '1,2,3,4,5,6,7'
            ],
            [
                'id' => 2,
                'title' => 'Laravel Framework',
                'instructor_ids' => '1,2,3,6,7'
            ],
            [
                'id' => 3,
                'title' => 'Symfony Framework',
                'instructor_ids' => '2,1,7,4'
            ]
        ];

        Instructor::query()->insert($instructors);
        Course::query()->insert($courses);
    }
}
