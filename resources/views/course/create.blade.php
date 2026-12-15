@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 mb-6">Create Course</h1>

        @include('partials.errors')

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="duration" class="block text-sm font-medium text-slate-700 mb-1">Duration (weeks)</label>
                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        min="1"
                        value="{{ old('duration') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>

                <div>
                    <label for="fee" class="block text-sm font-medium text-slate-700 mb-1">Fee</label>
                    <input
                        type="number"
                        id="fee"
                        name="fee"
                        min="0"
                        step="0.01"
                        value="{{ old('fee') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>
            </div>

            <div>
                <label for="difficulty" class="block text-sm font-medium text-slate-700 mb-1">Difficulty</label>
                <select
                    id="difficulty"
                    name="difficulty"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                    <option value="">-- Select --</option>
                    @foreach(\App\Models\Course::DIFFICULTIES as $difficulty)
                        <option
                            value="{{ $difficulty }}"
                            @selected(old('difficulty') === $difficulty)
                        >
                            {{ ucfirst($difficulty) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', '1') == '1')
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                >
                <label for="is_active" class="text-sm font-medium text-slate-700">Active</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors cursor-pointer"
                >
                    Create Course
                </button>
                <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
