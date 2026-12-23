@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">People</p>
            <h1 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-2 text-sm text-gray-600">Keep student contact and profile information up to date.</p>
        </div>
        <a class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto" href="{{ route('students.create') }}">
            Add student
        </a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="max-w-md">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search students</label>
            <input id="student-search" name="search" type="search"
                placeholder="Name, email or phone" autocomplete="off"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-[720px] w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Student</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Email</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Phone</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700">Date of birth</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                    <tr>
                        <td class="px-4 py-10 text-center text-sm text-gray-600" colspan="5">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between" id="student-pagination">
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:border-gray-200 disabled:bg-gray-50 disabled:text-gray-400" type="button" id="student-previous" disabled>Previous</button>
                <button class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:border-gray-200 disabled:bg-gray-50 disabled:text-gray-400" type="button" id="student-next">Next</button>
            </div>
        </div>
    </section>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;
        const studentsBaseUrl = @json(url('/students'));

        function escapeStudentHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td class="px-4 py-10 text-center text-sm text-gray-600" colspan="5"><p class="font-semibold text-gray-900">No students found.</p></td></tr>';
            }

            return data.students.map(student => {
                const birthDate = student.date_of_birth
                    ? new Date(`${student.date_of_birth}T00:00:00`).toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    })
                    : '—';

                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 align-top">
                            <a class="font-medium text-blue-600 hover:text-blue-700 hover:underline" href="${studentsBaseUrl}/${student.id}">${escapeStudentHtml(student.name)}</a>
                            <p class="mt-1 text-xs text-gray-500">ID ${student.id}</p>
                        </td>
                        <td class="px-4 py-4 align-top text-gray-700">${escapeStudentHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-4 align-top text-gray-700">${escapeStudentHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-4 align-top text-gray-700">${birthDate}</td>
                        <td class="px-4 py-4 align-top">
                            <div class="flex flex-wrap items-center gap-3">
                                <a class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline" href="${studentsBaseUrl}/${student.id}">View</a>
                                <a class="text-sm font-medium text-gray-700 hover:text-gray-900 hover:underline" href="${studentsBaseUrl}/${student.id}/edit">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value.trim();
            const params = new URLSearchParams({
                search,
                page: String(page)
            });

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Request failed (${response.status})`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td class="px-4 py-10 text-center text-sm text-gray-600" colspan="5"><p class="font-semibold text-gray-900">Unable to load students.</p><p class="mt-1">Please try again.</p></td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection
