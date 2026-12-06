@extends('layouts.app')

@section('title', 'Edit Student - Student Management System')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Student</h1>
        <p>Update the student record details.</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            @include('students._form', ['student' => $student])
            <div style="display:flex; gap:.75rem; margin-top:1.5rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
