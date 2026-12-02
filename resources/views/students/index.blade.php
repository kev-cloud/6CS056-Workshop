@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">People</p>
            <h1>Students</h1>
            <p class="muted">Keep student contact and profile information up to date.</p>
        </div>
        <a class="button button-primary" href="{{ route('students.create') }}">Add student</a>
    </div>

    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('students.index') }}">
            <div class="field search-field">
                <label for="student-search">Search students</label>
                <input id="student-search" name="search" type="search" value="{{ $search }}"
                    placeholder="Name or email" autocomplete="off">
            </div>
            <button class="button button-secondary" type="submit">Search</button>
            @if ($search !== '')
                <a class="text-link" href="{{ route('students.index') }}">Clear</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Date of birth</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <a class="table-primary-link" href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
                                <span class="table-secondary">ID {{ $student->id }}</span>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->date_of_birth?->format('M j, Y') ?? '—' }}</td>
                            <td class="actions">
                                <a class="text-link" href="{{ route('students.show', $student) }}">View</a>
                                <a class="text-link" href="{{ route('students.edit', $student) }}">Edit</a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}"
                                    onsubmit="return confirm('Delete this student? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button-link danger-link" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="5">
                                <strong>{{ $search !== '' ? 'No matching students' : 'No students yet' }}</strong>
                                <span>{{ $search !== '' ? 'Try another name or email address.' : 'Add your first student to get started.' }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $students])
    </section>
@endsection
