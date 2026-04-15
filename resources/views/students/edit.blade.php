<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Edit Student</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">← Back</a>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $student->first_name) }}">
            @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $student->last_name) }}">
            @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label>Course</label>
            <input type="text" name="course" class="form-control" value="{{ old('course', $student->course) }}">
            @error('course') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label>Year Level</label>
            <select name="year_level" class="form-control">
                <option value="">-- Select --</option>
                @foreach(range(1,4) as $y)
                    <option value="{{ $y }}" {{ old('year_level', $student->year_level) == $y ? 'selected' : '' }}>Year {{ $y }}</option>
                @endforeach
            </select>
            @error('year_level') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label>Contact Number</label>
            <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $student->contact_number) }}">
        </div>
        <button type="submit" class="btn btn-warning">Update Student</button>
    </form>
</body>
</html>