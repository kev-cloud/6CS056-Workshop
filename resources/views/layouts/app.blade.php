<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Institute') · Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ auth()->check() ? route('students.index') : route('login') }}">
                <span class="brand-mark" aria-hidden="true">T</span>
                <span>Training Institute</span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                @auth
                    <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>Students</a>
                    <a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>Courses</a>
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button-link" type="submit">Log out</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" @class(['active' => request()->routeIs('register')])>Register</a>
                    <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @include('partials.errors')

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="page-shell">Training Institute · Student and course management</div>
    </footer>
</body>
</html>
