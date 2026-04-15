<!DOCTYPE html>
<html>
<head>
    <title>View Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Student Details</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">← Back</a>
    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning mb-3">Edit</a>

    <table class="table table-bordered">
        <tr><th>ID</th><td>{{ $student->id }}</td></tr>
        <tr><th>First Name</th><td>{{ $student->first_name }}</td></tr>
        <tr><th>Last Name</th><td>{{ $student->last_name }}</td></tr>
        <tr><th>Email</th><td>{{ $student->email }}</td></tr>
        <tr><th>Course</th><td>{{ $student->course }}</td></tr>
        <tr><th>Year Level</th><td>{{ $student->year_level }}</td></tr>
        <tr><th>Contact</th><td>{{ $student->contact_number ?? '—' }}</td></tr>
        <tr><th>Created</th><td>{{ $student->created_at->format('M d, Y') }}</td></tr>
    </table>

</body>
</html>