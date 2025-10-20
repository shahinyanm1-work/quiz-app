<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::create([
            'title' => 'Демо квиз',
            'description' => 'Пример квиза для тестирования.',
        ]);

        $q1 = Question::create([
            'quiz_id' => $quiz->id,
            'text' => 'Какой ваш любимый цвет?',
            'type' => 'single',
            'position' => 0,
        ]);
        $q1->options()->createMany([
            ['text' => 'Красный', 'position' => 0],
            ['text' => 'Синий', 'position' => 1],
            ['text' => 'Зелёный', 'position' => 2],
        ]);

        $q2 = Question::create([
            'quiz_id' => $quiz->id,
            'text' => 'Выберите любимые фрукты',
            'type' => 'multiple',
            'position' => 1,
        ]);
        $q2->options()->createMany([
            ['text' => 'Яблоко', 'position' => 0],
            ['text' => 'Банан', 'position' => 1],
            ['text' => 'Виноград', 'position' => 2],
            ['text' => 'Апельсин', 'position' => 3],
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'text' => 'Оставьте комментарий',
            'type' => 'text',
            'position' => 2,
        ]);
    }
}


