@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Courses</h1>
            <p class="text-sm text-slate-500 mt-1">Browse, search, and manage training courses.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors"
        >
            + Create Course
        </a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="sr-only">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full sm:max-w-sm rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >
    </div>

    <p id="course-search-error" class="mb-4 text-sm text-red-600 empty:hidden"></p>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">ID</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Name</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Duration (weeks)</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Fee</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Difficulty</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Active</th>
                        <th class="px-4 py-3 text-right font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-slate-100">
                    @forelse($courses as $course)
                        <tr class="hover:bg-slate-50/75 transition-colors">
                            <td class="px-4 py-3 text-slate-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $course->duration }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ ucfirst($course->difficulty) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($course->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Yes</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">No</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('courses.show', $course) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="text-slate-600 hover:text-slate-900 font-medium">Edit</a>

                                <form
                                    action="{{ route('courses.destroy', $course) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Delete this course?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        let searchTimeout;
        let courseAbortController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatDifficulty(difficulty) {
            const text = String(difficulty ?? '');
            return text ? text.charAt(0).toUpperCase() + text.slice(1) : '';
        }

        async function searchCourses(search) {
            if (courseAbortController) {
                courseAbortController.abort();
            }

            courseAbortController = new AbortController();
            courseSearchError.textContent = '';

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`{{ route('courses.search') }}?${params.toString()}`, {
                    signal: courseAbortController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Failed to search courses. Please try again.';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const value = this.value;

            searchTimeout = setTimeout(() => {
                searchCourses(value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const activeBadge = course.is_active
                ? '<span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Yes</span>'
                : '<span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">No</span>';

            return `
                <tr class="hover:bg-slate-50/75 transition-colors">
                    <td class="px-4 py-3 text-slate-500">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(course.duration)}</td>
                    <td class="px-4 py-3 text-slate-600">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                            ${escapeHtml(formatDifficulty(course.difficulty))}
                        </span>
                    </td>
                    <td class="px-4 py-3">${activeBadge}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="/courses/${encodeURIComponent(course.id)}" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                        <a href="/courses/${encodeURIComponent(course.id)}/edit" class="text-slate-600 hover:text-slate-900 font-medium">Edit</a>

                        <form
                            action="/courses/${encodeURIComponent(course.id)}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Delete this course?')"
                        >
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
