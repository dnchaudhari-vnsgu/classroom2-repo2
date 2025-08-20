@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Students</h2>
  <a href="{{ route('students.create') }}" class="btn btn-success">+ Add Student</a>
</div>

@if($students->count())
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Course</th>
          <th width="220">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($students as $student)
          <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->course }}</td>
            <td>
              <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">View</a>
              <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-primary">Edit</a>
              <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this student?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{ $students->links() }}
@else
  <div class="alert alert-secondary">No students yet. Click “Add Student”.</div>
@endif
@endsection
