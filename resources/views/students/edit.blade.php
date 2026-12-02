@extends('layouts.app')

@section('title', 'Edit student')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Students / {{ $student->name }}</p>
            <h1>Edit student</h1>
            <p class="muted">Update the student's saved information.</p>
        </div>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')
            @include('students._form')
        </form>
    </section>
@endsection
