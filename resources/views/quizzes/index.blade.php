@extends('layout')

@section('title', 'Квизы')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-semibold mb-4">Квизы</h1>
        @if($quizzes->count())
            <ul class="space-y-3">
                @foreach($quizzes as $quiz)
                    <li class="bg-white shadow rounded p-4 flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-medium">{{ $quiz->title }}</h2>
                            @if($quiz->description)
                                <p class="text-sm text-gray-600 mt-1">{{ $quiz->description }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-1">Вопросов: {{ $quiz->questions_count }}</p>
                        </div>
                        <a href="{{ route('quizzes.show', $quiz) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded">
                            Пройти
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">
                {{ $quizzes->links() }}
            </div>
        @else
            <div class="bg-white shadow rounded p-6 text-center text-gray-600">
                Квизы не найдены
            </div>
        @endif
    </div>
@endsection


