@extends('layouts.app')

@section('title', 'Add Student - Student Management System')

@section('content')
<div class="page-header">
    <div>
        <h1>Add Student</h1>
        <p>Create a new student record.</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            @include('students._form', ['student' => null])
            <div style="display:flex; gap:.75rem; margin-top:1.5rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
