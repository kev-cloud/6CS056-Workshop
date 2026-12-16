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
                    placeholder="Search by course name..." autocomplete="off">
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
                <tbody id="course-results">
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

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let courseSearchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Search failed (${response.status})`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildCourseRow).join('')
                    : '<tr><td class="empty-state" colspan="6"><strong>No courses found.</strong></td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr><td class="empty-state" colspan="6"><strong>Unable to load courses.</strong><span>Please try again.</span></td></tr>';
            }
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function buildCourseRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const status = course.is_active ? 'Active' : 'Inactive';
            const statusClass = course.is_active ? 'status-active' : 'status-inactive';

            return `
                <tr>
                    <td>
                        <a class="table-primary-link" href="/courses/${course.id}">${escapeHtml(course.name)}</a>
                        <span class="table-secondary">${escapeHtml(course.description).slice(0, 70)}</span>
                    </td>
                    <td>${escapeHtml(course.duration)} ${course.duration === 1 ? 'week' : 'weeks'}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td><span class="badge">${escapeHtml(course.difficulty)}</span></td>
                    <td><span class="status ${statusClass}">${status}</span></td>
                    <td class="actions">
                        <a class="text-link" href="/courses/${course.id}">View</a>
                        <a class="text-link" href="/courses/${course.id}/edit">Edit</a>
                        <form method="POST" action="/courses/${course.id}" onsubmit="return confirm('Delete this course? This action cannot be undone.')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="button-link danger-link" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
@endsection
