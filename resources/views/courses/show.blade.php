@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('courses.index') }}">Courses</a> / Details</p>
            <h1>{{ $course->name }}</h1>
            <p class="muted">Course record #{{ $course->id }}</p>
        </div>
        <a class="button button-primary" href="{{ route('courses.edit', $course) }}">Edit course</a>
    </div>
    <section class="panel details-panel">
        <dl class="details-grid">
            <div><dt>Duration</dt><dd>{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</dd></div>
            <div><dt>Fee</dt><dd>{{ number_format((float) $course->fee, 2) }}</dd></div>
            <div><dt>Difficulty</dt><dd><span class="badge">{{ $course->difficulty }}</span></dd></div>
            <div><dt>Availability</dt><dd><span @class(['status', 'status-active' => $course->is_active, 'status-inactive' => ! $course->is_active])>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></dd></div>
            <div><dt>Created</dt><dd>{{ $course->created_at->format('F j, Y') }}</dd></div>
            <div class="detail-wide"><dt>Description</dt><dd class="description">{{ $course->description }}</dd></div>
        </dl>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ route('courses.index') }}">Back to courses</a>
        </div>
    </section>
@endsection
