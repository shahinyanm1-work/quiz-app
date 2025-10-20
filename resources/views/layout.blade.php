<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Квизы')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
    <header class="bg-white border-b">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('quizzes.index') }}" class="text-xl font-semibold text-gray-900">Quiz App</a>
            <nav class="text-sm text-gray-600">
                <a href="{{ route('quizzes.index') }}" class="hover:text-gray-900">Квизы</a>
            </nav>
        </div>
    </header>
    <main class="max-w-5xl mx-auto px-4 py-6">
        @yield('content')
    </main>
    
</body>
</html>


