@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">
                <a href="{{ route('students.index') }}" class="hover:underline">Students</a> / Profile
            </p>
            <h1 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">{{ $student->name }}</h1>
            <p class="mt-2 text-sm text-gray-600">Student record #{{ $student->id }}</p>
        </div>
        <a class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto" href="{{ route('students.edit', $student) }}">
            Edit student
        </a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Email address</dt>
                <dd class="mt-1 text-base text-gray-900">
                    <a href="mailto:{{ $student->email }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">{{ $student->email }}</a>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Phone number</dt>
                <dd class="mt-1 text-base text-gray-900">
                    <a href="tel:{{ $student->phone }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">{{ $student->phone }}</a>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date of birth</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('F j, Y') ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Created</dt>
                <dd class="mt-1 text-base text-gray-900">{{ $student->created_at->format('F j, Y') }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-2 whitespace-pre-line text-base leading-7 text-gray-900">{{ $student->address ?: 'Not provided' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
            <a class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto" href="{{ route('students.index') }}">
                Back to students
            </a>
        </div>
    </section>
@endsection
