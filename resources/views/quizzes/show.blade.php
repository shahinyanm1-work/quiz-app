@extends('layout')

@section('title', $quiz->title)

@section('content')
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('quizzes.index') }}" class="text-blue-600 hover:underline text-sm">← Все квизы</a>
        <h1 class="text-2xl font-semibold mt-2">{{ $quiz->title }}</h1>
        @if($quiz->description)
            <p class="text-gray-700 mt-2">{{ $quiz->description }}</p>
        @endif

        <div class="mt-3">
            <a href="{{ route('responses.index', $quiz) }}" class="text-sm text-blue-600 hover:underline">Смотреть все прохождения</a>
        </div>

        <form action="{{ route('responses.store', $quiz) }}" method="POST" class="mt-6 bg-white shadow rounded p-6 space-y-6">
            @csrf

            @foreach($quiz->questions as $question)
                <div class="border-b pb-4 last:border-b-0">
                    <h2 class="font-medium">{{ $question->position + 1 }}. {{ $question->text }}</h2>

                    @if($question->type === 'text')
                        <textarea name="answers[{{ $question->id }}]" rows="3" class="mt-3 w-full border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500"></textarea>
                    @elseif($question->type === 'single')
                        <div class="mt-3 space-y-2">
                            @foreach($question->options as $option)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="text-blue-600 focus:ring-blue-500">
                                    <span>{{ $option->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    @elseif($question->type === 'multiple')
                        <div class="mt-3 space-y-2">
                            @foreach($question->options as $option)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option->id }}" class="text-blue-600 focus:ring-blue-500">
                                    <span>{{ $option->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="pt-2">
                <button type="submit" class="inline-flex items-center px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded">
                    Отправить
                </button>
            </div>
        </form>
    </div>
@endsection


