<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Institute') · Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="bg-gray-900 text-white">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between">
                <a class="flex items-center gap-3 text-lg font-semibold tracking-tight" href="{{ auth()->check() ? route('students.index') : route('login') }}">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-blue-600 text-sm font-bold text-white" aria-hidden="true">T</span>
                    <span>Training Institute</span>
                </a>

                <nav class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3" aria-label="Main navigation">
                    @auth
                        <a href="{{ route('students.index') }}" @class([
                            'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                            'bg-gray-800 text-white' => request()->routeIs('students.*'),
                            'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('students.*'),
                        ])>Students</a>
                        <a href="{{ route('courses.index') }}" @class([
                            'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                            'bg-gray-800 text-white' => request()->routeIs('courses.*'),
                            'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('courses.*'),
                        ])>Courses</a>
                        <span class="px-3 py-2 text-sm text-gray-300 md:ml-2">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="md:ml-1">
                            @csrf
                            <button class="w-full cursor-pointer rounded-md bg-gray-800 px-3 py-2 text-left text-sm font-medium text-gray-200 transition-colors hover:bg-gray-700 hover:text-white md:w-auto" type="submit">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('register') }}" @class([
                            'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                            'bg-gray-800 text-white' => request()->routeIs('register'),
                            'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('register'),
                        ])>Register</a>
                        <a href="{{ route('login') }}" @class([
                            'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                            'bg-gray-800 text-white' => request()->routeIs('login'),
                            'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('login'),
                        ])>Login</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col px-4 py-8 sm:px-6 sm:py-10">
            @if (session('success'))
                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @include('partials.errors')

            @yield('content')
        </main>

        <footer class="border-t border-gray-200 bg-white">
            <div class="mx-auto w-full max-w-6xl px-4 py-5 text-center text-sm text-gray-500 sm:px-6">
                Training Institute · Student and course management
            </div>
        </footer>
    </div>
</body>
</html>
