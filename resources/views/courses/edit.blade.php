@extends('layouts.app')

@section('title', 'Edit course')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Courses / {{ $course->name }}</p>
            <h1>Edit course</h1>
            <p class="muted">Update the course details and availability.</p>
        </div>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            @include('courses._form')
        </form>
    </section>
@endsection
