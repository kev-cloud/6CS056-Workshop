@extends('layouts.app')

@section('title', 'Add student')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Students</p>
            <h1>Add a student</h1>
            <p class="muted">Enter the student's details. Fields marked with * are required.</p>
        </div>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            @include('students._form')
        </form>
    </section>
@endsection
