@extends('layout')

@section('title', 'Результат: ' . $quiz->title)

@section('content')
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('quizzes.index') }}" class="text-blue-600 hover:underline text-sm">← Все квизы</a>
        <h1 class="text-2xl font-semibold mt-2">{{ $quiz->title }}</h1>

        <div class="bg-white shadow rounded p-6 mt-4 space-y-6">
            @foreach($quiz->questions as $question)
                <div>
                    <h2 class="font-medium">{{ $question->position + 1 }}. {{ $question->text }}</h2>
                    <div class="mt-2 text-gray-800">
                        @php
                            $answers = $response->answers->where('question_id', $question->id);
                        @endphp

                        @if($answers->isEmpty())
                            <p class="text-gray-500">Нет ответа</p>
                        @else
                            @if($question->type === 'text')
                                <p class="whitespace-pre-wrap">{{ optional($answers->first())->text_answer }}</p>
                            @else
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($answers as $ans)
                                        <li>{{ optional($ans->option)->text }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="text-sm text-gray-500">
                Отправлено: {{ $response->created_at->format('d.m.Y H:i') }}
            </div>
        </div>
    </div>
@endsection


