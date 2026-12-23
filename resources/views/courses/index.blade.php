@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Learning</p>
            <h1 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-2 text-sm text-gray-600">Manage the institute's course catalogue and availability.</p>
        </div>
        <a class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto" href="{{ route('courses.create') }}">
            Add course
        </a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <form class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4 lg:items-end" method="GET" action="{{ route('courses.index') }}">
            <div class="md:col-span-2 lg:col-span-1">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search courses</label>
                <input id="course-search" name="search" type="search" value="{{ $search }}"
                    placeholder="Search by course name..." autocomplete="off"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty</label>
                <select id="difficulty" name="difficulty"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">All levels</option>
                    @foreach ($difficulties as $level)
                        <option value="{{ $level }}" @selected($difficulty === $level)>{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="active" class="mb-1 block text-sm font-medium text-gray-700">Availability</label>
                <select id="active" name="active"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">All courses</option>
                    <option value="1" @selected($active === '1')>Active</option>
                    <option value="0" @selected($active === '0')>Inactive</option>
                </select>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row md:col-span-2 lg:col-span-1">
                <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto" type="submit">Apply filters</button>
                @if ($search !== '' || $difficulty !== '' || $active !== '')
                    <a class="inline-flex items-center justify-center px-1 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:underline" href="{{ route('courses.index') }}">Clear</a>
                @endif
            </div>
        </form>

        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-[760px] w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Course</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Duration</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Fee</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Difficulty</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Status</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 bg-white">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 align-top">
                                <a class="font-medium text-blue-600 hover:text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
                                <p class="mt-1 max-w-xs text-xs text-gray-500 sm:max-w-sm">{{ \Illuminate\Support\Str::limit($course->description, 70) }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top text-gray-700">{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 align-top text-gray-700">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">{{ $course->difficulty }}</span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset',
                                    'bg-green-50 text-green-700 ring-green-200' => $course->is_active,
                                    'bg-gray-100 text-gray-700 ring-gray-300' => ! $course->is_active,
                                ])>{{ $course->is_active ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                    <a class="text-sm font-medium text-gray-700 hover:text-gray-900 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                        onsubmit="return confirm('Delete this course? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-700 hover:underline" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-10 text-center text-sm text-gray-600" colspan="6">
                                <p class="font-semibold text-gray-900">{{ $search !== '' || $difficulty !== '' || $active !== '' ? 'No matching courses' : 'No courses yet' }}</p>
                                <p class="mt-1">{{ $search !== '' || $difficulty !== '' || $active !== '' ? 'Try changing or clearing the filters.' : 'Add your first course to get started.' }}</p>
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
                    : '<tr><td class="px-4 py-10 text-center text-sm text-gray-600" colspan="6"><p class="font-semibold text-gray-900">No courses found.</p></td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr><td class="px-4 py-10 text-center text-sm text-gray-600" colspan="6"><p class="font-semibold text-gray-900">Unable to load courses.</p><p class="mt-1">Please try again.</p></td></tr>';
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
            const statusClass = course.is_active
                ? 'bg-green-50 text-green-700 ring-green-200'
                : 'bg-gray-100 text-gray-700 ring-gray-300';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 align-top">
                        <a class="font-medium text-blue-600 hover:text-blue-700 hover:underline" href="/courses/${course.id}">${escapeHtml(course.name)}</a>
                        <p class="mt-1 max-w-xs text-xs text-gray-500 sm:max-w-sm">${escapeHtml(course.description).slice(0, 70)}</p>
                    </td>
                    <td class="whitespace-nowrap px-4 py-4 align-top text-gray-700">${escapeHtml(course.duration)} ${course.duration === 1 ? 'week' : 'weeks'}</td>
                    <td class="whitespace-nowrap px-4 py-4 align-top text-gray-700">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-4 align-top">
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">${escapeHtml(course.difficulty)}</span>
                    </td>
                    <td class="px-4 py-4 align-top">
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ${statusClass}">${status}</span>
                    </td>
                    <td class="px-4 py-4 align-top">
                        <div class="flex flex-wrap items-center gap-3">
                            <a class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline" href="/courses/${course.id}">View</a>
                            <a class="text-sm font-medium text-gray-700 hover:text-gray-900 hover:underline" href="/courses/${course.id}/edit">Edit</a>
                            <form method="POST" action="/courses/${course.id}" onsubmit="return confirm('Delete this course? This action cannot be undone.')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-700 hover:underline" type="submit">Delete</button>
                            </form>
                        </div>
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
