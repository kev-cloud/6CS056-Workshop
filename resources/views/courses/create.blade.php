@extends('layouts.app')

@section('title', 'Add course')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Courses</p>
            <h1>Add a course</h1>
            <p class="muted">Create a listing for a course offered by the institute.</p>
        </div>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ route('courses.store') }}">
            @csrf
            @include('courses._form')
        </form>
    </section>
@endsection
