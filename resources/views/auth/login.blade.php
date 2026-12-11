@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="panel form-panel">
        <div class="page-heading"><div><p class="eyebrow">Welcome back</p><h1>Log in</h1></div></div>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field field-wide">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field field-wide">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="form-actions"><button class="button button-primary" type="submit">Log in</button></div>
        </form>
    </section>
@endsection
