<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Response;
use App\Models\ResponseAnswer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResponseController extends Controller
{
    public function index(Quiz $quiz): View
    {
        $responses = Response::query()
            ->where('quiz_id', $quiz->id)
            ->latest('id')
            ->paginate(15);

        return view('response.index', compact('quiz', 'responses'));
    }

    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        $quiz->load('questions');

        $validated = $request->validate([
            'answers' => ['array'],
            'answers.*' => ['nullable'],
        ]);

        $userId = auth()->id();
        $ip = $request->ip();

        $response = DB::transaction(function () use ($quiz, $validated, $userId, $ip) {
            $response = Response::create([
                'quiz_id' => $quiz->id,
                'user_id' => $userId,
                'ip_address' => $ip,
            ]);

            $answers = $validated['answers'] ?? [];

            foreach ($quiz->questions as $question) {
                $payload = $answers[$question->id] ?? null;

                if ($question->type === 'text') {
                    if ($payload !== null && $payload !== '') {
                        ResponseAnswer::create([
                            'response_id' => $response->id,
                            'question_id' => $question->id,
                            'text_answer' => (string) $payload,
                        ]);
                    }
                    continue;
                }

                if ($question->type === 'single') {
                    if ($payload) {
                        ResponseAnswer::create([
                            'response_id' => $response->id,
                            'question_id' => $question->id,
                            'option_id' => (int) $payload,
                        ]);
                    }
                    continue;
                }

                if ($question->type === 'multiple') {
                    $optionIds = is_array($payload) ? $payload : [];
                    foreach ($optionIds as $optionId) {
                        ResponseAnswer::create([
                            'response_id' => $response->id,
                            'question_id' => $question->id,
                            'option_id' => (int) $optionId,
                        ]);
                    }
                }
            }

            return $response;
        });

        return redirect()->route('responses.show', [$quiz, $response]);
    }

    public function show(Quiz $quiz, Response $response): View
    {
        abort_unless($response->quiz_id === $quiz->id, 404);

        $quiz->load(['questions.options']);
        $response->load(['answers' => function ($q) {
            $q->with(['question', 'option']);
        }]);

        return view('response.show', compact('quiz', 'response'));
    }
}


