@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">
                <a href="{{ route('courses.index') }}" class="hover:underline">Courses</a> / Details
            </p>
            <h1 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">{{ $course->name }}</h1>
            <p class="mt-2 text-sm text-gray-600">Course record #{{ $course->id }}</p>
        </div>
        <a class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto" href="{{ route('courses.edit', $course) }}">
            Edit course
        </a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-2">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">{{ $course->difficulty }}</span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Availability</dt>
                <dd class="mt-2">
                    <span @class([
                        'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset',
                        'bg-green-50 text-green-700 ring-green-200' => $course->is_active,
                        'bg-gray-100 text-gray-700 ring-gray-300' => ! $course->is_active,
                    ])>{{ $course->is_active ? 'Active' : 'Inactive' }}</span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Created</dt>
                <dd class="mt-1 text-base text-gray-900">{{ $course->created_at->format('F j, Y') }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-2 whitespace-pre-line text-base leading-7 text-gray-900">{{ $course->description }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
            <a class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto" href="{{ route('courses.index') }}">
                Back to courses
            </a>
        </div>
    </section>
@endsection
