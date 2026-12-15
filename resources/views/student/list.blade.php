@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Students</h1>
            <p class="text-sm text-slate-500 mt-1">Manage enrolled students with live search and pagination.</p>
        </div>

        <a
            href="{{ route('students.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors"
        >
            + Create Student
        </a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="sr-only">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full sm:max-w-sm rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >
    </div>

    <p id="student-error" class="mb-4 text-sm text-red-600 empty:hidden"></p>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">ID</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Name</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Email</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Phone</th>
                        <th class="px-4 py-3 text-right font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-slate-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between text-sm">
        <button
            type="button"
            id="student-previous"
            disabled
            class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors cursor-pointer"
        >
            Previous
        </button>

        <span id="student-page" class="text-slate-600 font-medium">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
            class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors cursor-pointer"
        >
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const studentError = document.querySelector('#student-error');

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            studentError.textContent = '';

            try {
                const search = studentSearchInput.value;
                const params = new URLSearchParams({
                    search,
                    page: String(page),
                });

                const response = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentError.textContent = 'Failed to load students. Please try again.';
            }
        }

        function renderStudents(data) {
            if (!data.students || data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            return data.students.map((student) => `
                <tr class="hover:bg-slate-50/75 transition-colors">
                    <td class="px-4 py-3 text-slate-500">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="/students/${encodeURIComponent(student.id)}" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                        <a href="/students/${encodeURIComponent(student.id)}/edit" class="text-slate-600 hover:text-slate-900 font-medium">Edit</a>

                        <form
                            action="/students/${encodeURIComponent(student.id)}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Delete this student?')"
                        >
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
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

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection
