@php
    $s = $student;
@endphp
<div class="form-grid">
    <div class="field">
        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $s?->student_id) }}" required placeholder="e.g. 2024-001">
        @error('student_id') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $s?->full_name) }}" required placeholder="e.g. Juan Dela Cruz">
        @error('full_name') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="course">Course</label>
        <input type="text" id="course" name="course" value="{{ old('course', $s?->course) }}" required placeholder="e.g. BSIT">
        @error('course') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="year">Year</label>
        <select id="year" name="year" required>
            <option value="">Select year</option>
            @foreach(['1st Year','2nd Year','3rd Year','4th Year'] as $year)
                <option value="{{ $year }}" {{ old('year', $s?->year) === $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>
        @error('year') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="section">Section</label>
        <input type="text" id="section" name="section" value="{{ old('section', $s?->section) }}" required placeholder="e.g. A">
        @error('section') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach(['Active','Inactive'] as $status)
                <option value="{{ $status }}" {{ old('status', $s?->status ?? 'Active') === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <span class="error-text">{{ $message }}</span> @enderror
    </div>
</div>
