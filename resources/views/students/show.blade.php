@extends('layouts.app')

@section('title', 'Student Details - Student Management System')

@section('content')
<div class="page-header">
    <div>
        <h1>Student Details</h1>
        <p>Viewing record for {{ $student->full_name }}.</p>
    </div>
    <div class="actions">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail">
                <div class="label">Database ID</div>
                <div class="value">{{ $student->id }}</div>
            </div>
            <div class="detail">
                <div class="label">Student ID</div>
                <div class="value">{{ $student->student_id }}</div>
            </div>
            <div class="detail">
                <div class="label">Full Name</div>
                <div class="value">{{ $student->full_name }}</div>
            </div>
            <div class="detail">
                <div class="label">Course</div>
                <div class="value">{{ $student->course }}</div>
            </div>
            <div class="detail">
                <div class="label">Year</div>
                <div class="value">{{ $student->year }}</div>
            </div>
            <div class="detail">
                <div class="label">Section</div>
                <div class="value">{{ $student->section }}</div>
            </div>
            <div class="detail">
                <div class="label">Status</div>
                <div class="value">
                    <span class="badge {{ $student->status === 'Active' ? 'badge-active' : 'badge-inactive' }}">{{ $student->status }}</span>
                </div>
            </div>
            <div class="detail">
                <div class="label">Created At</div>
                <div class="value">{{ $student->created_at?->format('F d, Y h:i A') }}</div>
            </div>
            <div class="detail">
                <div class="label">Updated At</div>
                <div class="value">{{ $student->updated_at?->format('F d, Y h:i A') }}</div>
            </div>
        </div>

        <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid var(--border);">
            <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student record?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Student</button>
            </form>
        </div>
    </div>
</div>
@endsection
