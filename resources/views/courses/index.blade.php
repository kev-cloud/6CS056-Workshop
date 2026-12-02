@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Learning</p>
            <h1>Courses</h1>
            <p class="muted">Manage the institute's course catalogue and availability.</p>
        </div>
        <a class="button button-primary" href="{{ route('courses.create') }}">Add course</a>
    </div>

    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('courses.index') }}">
            <div class="field search-field">
                <label for="course-search">Search courses</label>
                <input id="course-search" name="search" type="search" value="{{ $search }}"
                    placeholder="Name or description" autocomplete="off">
            </div>
            <div class="field filter-field">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    <option value="">All levels</option>
                    @foreach ($difficulties as $level)
                        <option value="{{ $level }}" @selected($difficulty === $level)>{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field filter-field">
                <label for="active">Availability</label>
                <select id="active" name="active">
                    <option value="">All courses</option>
                    <option value="1" @selected($active === '1')>Active</option>
                    <option value="0" @selected($active === '0')>Inactive</option>
                </select>
            </div>
            <button class="button button-secondary" type="submit">Apply filters</button>
            @if ($search !== '' || $difficulty !== '' || $active !== '')
                <a class="text-link" href="{{ route('courses.index') }}">Clear</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Course</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Fee</th>
                        <th scope="col">Difficulty</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <a class="table-primary-link" href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
                                <span class="table-secondary">{{ \Illuminate\Support\Str::limit($course->description, 70) }}</span>
                            </td>
                            <td>{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</td>
                            <td>{{ number_format((float) $course->fee, 2) }}</td>
                            <td><span class="badge">{{ $course->difficulty }}</span></td>
                            <td><span @class(['status', 'status-active' => $course->is_active, 'status-inactive' => ! $course->is_active])>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="actions">
                                <a class="text-link" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="text-link" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                    onsubmit="return confirm('Delete this course? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button-link danger-link" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="6">
                                <strong>{{ $search !== '' || $difficulty !== '' || $active !== '' ? 'No matching courses' : 'No courses yet' }}</strong>
                                <span>{{ $search !== '' || $difficulty !== '' || $active !== '' ? 'Try changing or clearing the filters.' : 'Add your first course to get started.' }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $courses])
    </section>
@endsection
