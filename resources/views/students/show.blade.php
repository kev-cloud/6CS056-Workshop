@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('students.index') }}">Students</a> / Profile</p>
            <h1>{{ $student->name }}</h1>
            <p class="muted">Student record #{{ $student->id }}</p>
        </div>
        <a class="button button-primary" href="{{ route('students.edit', $student) }}">Edit student</a>
    </div>
    <section class="panel details-panel">
        <dl class="details-grid">
            <div><dt>Email address</dt><dd><a href="mailto:{{ $student->email }}">{{ $student->email }}</a></dd></div>
            <div><dt>Phone number</dt><dd><a href="tel:{{ $student->phone }}">{{ $student->phone }}</a></dd></div>
            <div><dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('F j, Y') ?? 'Not provided' }}</dd></div>
            <div><dt>Age</dt><dd>{{ $student->age ?? 'Not available' }}</dd></div>
            <div><dt>Created</dt><dd>{{ $student->created_at->format('F j, Y') }}</dd></div>
            <div class="detail-wide"><dt>Address</dt><dd>{{ $student->address ?: 'Not provided' }}</dd></div>
        </dl>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ route('students.index') }}">Back to students</a>
        </div>
    </section>
@endsection
