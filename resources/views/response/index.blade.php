@extends('layout')

@section('title', 'Прохождения: ' . $quiz->title)

@section('content')
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('quizzes.show', $quiz) }}" class="text-blue-600 hover:underline text-sm">← Назад к квизу</a>
        <h1 class="text-2xl font-semibold mt-2">Прохождения: {{ $quiz->title }}</h1>

        <div class="bg-white shadow rounded mt-4 divide-y">
            @forelse($responses as $resp)
                <div class="p-4 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        <div>ID: {{ $resp->id }}</div>
                        <div class="text-gray-500">{{ $resp->created_at->format('d.m.Y H:i') }} • IP {{ $resp->ip_address ?? '—' }}</div>
                    </div>
                    <a href="{{ route('responses.show', [$quiz, $resp]) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded">Открыть</a>
                </div>
            @empty
                <div class="p-6 text-center text-gray-600">Пока нет прохождений</div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $responses->links() }}
        </div>
    </div>
@endsection


