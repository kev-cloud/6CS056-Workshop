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
        <div class="filter-form">
            <div class="field search-field">
                <label for="student-search">Search students</label>
                <input id="student-search" name="search" type="search"
                    placeholder="Name, email or phone" autocomplete="off">
            </div>
        </div>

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
                <tbody id="student-table-body">
                    <tr>
                        <td class="empty-state" colspan="5">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pagination" id="student-pagination">
            <span id="student-page">Page 1</span>
            <div class="pagination-controls">
                <button class="button button-secondary" type="button" id="student-previous" disabled>Previous</button>
                <button class="button button-secondary" type="button" id="student-next">Next</button>
            </div>
        </div>
    </section>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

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
                return '<tr><td class="empty-state" colspan="5"><strong>No students found.</strong></td></tr>';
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
                    <tr>
                        <td>
                            <a class="table-primary-link" href="/students/${student.id}">${escapeStudentHtml(student.name)}</a>
                            <span class="table-secondary">ID ${student.id}</span>
                        </td>
                        <td>${escapeStudentHtml(student.email)}</td>
                        <td>${escapeStudentHtml(student.phone)}</td>
                        <td>${birthDate}</td>
                        <td class="actions">
                            <a class="text-link" href="/students/${student.id}">View</a>
                            <a class="text-link" href="/students/${student.id}/edit">Edit</a>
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
                    '<tr><td class="empty-state" colspan="5"><strong>Unable to load students.</strong><span>Please try again.</span></td></tr>';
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
