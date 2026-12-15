@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Student Details</h1>
            <a
                href="{{ route('students.edit', $student) }}"
                class="rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors"
            >
                Edit Student
            </a>
        </div>

        <dl class="divide-y divide-slate-100 text-sm">
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">ID</dt>
                <dd class="col-span-2 text-slate-900">{{ $student->id }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Name</dt>
                <dd class="col-span-2 font-medium text-slate-900">{{ $student->name }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Email</dt>
                <dd class="col-span-2 text-slate-700">{{ $student->email }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Phone</dt>
                <dd class="col-span-2 text-slate-900">{{ $student->phone }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Address</dt>
                <dd class="col-span-2 text-slate-700">{{ $student->address ?: '—' }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Date of Birth</dt>
                <dd class="col-span-2 text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
            </div>
            <div class="py-3 grid grid-cols-3 gap-4">
                <dt class="font-medium text-slate-500">Age</dt>
                <dd class="col-span-2 text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-6 pt-4 border-t border-slate-100">
            <a href="{{ route('students.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← Back to Students
            </a>
        </div>
    </div>
@endsection
