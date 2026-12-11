@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="panel form-panel">
        <div class="page-heading"><div><p class="eyebrow">Training Institute</p><h1>Create an account</h1></div></div>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field field-wide">
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field field-wide">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required>
                </div>
            </div>
            <div class="form-actions"><button class="button button-primary" type="submit">Register</button></div>
        </form>
    </section>
@endsection
