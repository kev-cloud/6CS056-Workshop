@extends('layouts.app')

@section('title', 'Add student')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Students</p>
        <h1 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">Add a student</h1>
        <p class="mt-2 text-sm text-gray-600">Enter the student's details. Fields marked with * are required.</p>
    </div>

    <section class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            @include('students._form')
        </form>
    </section>
@endsection
