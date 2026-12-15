@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Course Details</h1>
            <a
                href="{{ route('courses.edit', $course) }}"
                class="rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors"
            >
                Edit Course
            </a>
        </div>

        <dl class="divide-y divide-slate-100 text-sm">
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">ID</dt>
                <dd class="col-span-2 text-slate-900">{{ $course->id }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Name</dt>
                <dd class="col-span-2 font-medium text-slate-900">{{ $course->name }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Description</dt>
                <dd class="col-span-2 text-slate-700">{{ $course->description ?: '—' }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Duration</dt>
                <dd class="col-span-2 text-slate-900">{{ $course->duration }} weeks</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Fee</dt>
                <dd class="col-span-2 text-slate-900">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Difficulty</dt>
                <dd class="col-span-2 text-slate-900">{{ ucfirst($course->difficulty) }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Active</dt>
                <dd class="col-span-2 text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>

        <div class="mt-6 pt-4 border-t border-slate-100">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← Back to Courses
            </a>
        </div>
    </div>
@endsection

