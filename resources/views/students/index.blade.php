@extends('layouts.app')

@section('title', 'Students - Student Management System')

@section('content')
@php
    $sortOptions = [
        'created_at:desc' => 'Newest first',
        'created_at:asc' => 'Oldest first',
        'full_name:asc' => 'Name (A–Z)',
        'full_name:desc' => 'Name (Z–A)',
        'student_id:asc' => 'Student ID (A–Z)',
        'student_id:desc' => 'Student ID (Z–A)',
        'course:asc' => 'Course (A–Z)',
        'course:desc' => 'Course (Z–A)',
        'year:asc' => 'Year (lowest first)',
        'year:desc' => 'Year (highest first)',
        'section:asc' => 'Section (A–Z)',
        'section:desc' => 'Section (Z–A)',
        'status:asc' => 'Status (Active first)',
        'status:desc' => 'Status (Inactive first)',
    ];
    $selectedSort = $sort.':'.$direction;
@endphp

<div class="page-header">
    <div>
        <h1>Students</h1>
        <p>Manage student records, details, and status.</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
</div>

<div class="stats">
    <div class="stat">
        <span>Total students</span>
        <strong>{{ $stats['total'] }}</strong>
    </div>
    <div class="stat stat-active">
        <span>Active</span>
        <strong>{{ $stats['active'] }}</strong>
    </div>
    <div class="stat stat-inactive">
        <span>Inactive</span>
        <strong>{{ $stats['inactive'] }}</strong>
    </div>
    <div class="stat">
        <span>Courses</span>
        <strong>{{ $stats['courses'] }}</strong>
    </div>
</div>

<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('students.index') }}" class="search-form">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search by ID, name, course, year, section, or status" aria-label="Search students">
            <div class="sort-control">
                <label for="sort">Sort by</label>
                <select id="sort" name="sort" onchange="this.form.submit()">
                    @foreach($sortOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedSort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sort-control">
                <label for="status-filter">Status</label>
                <select id="status-filter" name="status" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach(['Active', 'Inactive'] as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            @if($search !== '' || $status !== '' || $selectedSort !== 'created_at:desc')
                <a href="{{ route('students.index', ['reset' => 1]) }}" class="btn btn-secondary btn-sm">Clear</a>
            @endif
        </form>
        <span class="muted">
            {{ $students->total() }} {{ $students->total() === 1 ? 'student' : 'students' }}
            @if($search !== '')
                matching &ldquo;{{ $search }}&rdquo;
            @endif
        </span>
    </div>

    <div class="table-wrap">
        @if($students->count())
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Section</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td><strong>{{ $student->student_id }}</strong></td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->course }}</td>
                            <td>{{ $student->year }}</td>
                            <td>{{ $student->section }}</td>
                            <td>
                                <span class="badge {{ $student->status === 'Active' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $student->status }}
                                </span>
                            </td>
                            <td class="muted">{{ $student->created_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                @if($search !== '' || $status !== '')
                    <strong>No matching students</strong>
                    No student records match the current search and filters.
                    <div style="margin-top:1rem;">
                        <a href="{{ route('students.index', ['reset' => 1]) }}" class="btn btn-secondary">Clear filters</a>
                    </div>
                @else
                    <strong>No students yet</strong>
                    Add your first student record to get started.
                    <div style="margin-top:1rem;">
                        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
                    </div>
                @endif
            </div>
        @endif
    </div>
    @if($students->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid var(--border);">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection
