<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Weather') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <x-application-logo class="w-8 h-8 fill-current text-gray-600" />
                <span class="font-semibold">Weather</span>
            </a>

            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('weather') }}" class="underline">Search</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="underline">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="underline">My account</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="underline">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="underline">Log in</a>
                    <a href="{{ route('register') }}" class="underline">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-8">
        {{ $slot }}
    </main>
</body>
</html>
