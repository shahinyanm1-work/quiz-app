<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Contracts\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::query()
            ->withCount('questions')
            ->latest('id')
            ->paginate(10);

        return view('quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz): View
    {
        $quiz->load(['questions.options']);

        return view('quizzes.show', compact('quiz'));
    }
}


