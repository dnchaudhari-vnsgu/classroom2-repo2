@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
  <div class="card-header"><strong>Student #{{ $student->id }}</strong></div>
  <div class="card-body">
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone ?? '—' }}</p>
    <p><strong>Course:</strong> {{ $student->course ?? '—' }}</p>
  </div>
  <div class="card-footer d-flex gap-2">
    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    <form action="{{ route('students.destroy', $student) }}" method="POST" class="ms-auto" onsubmit="return confirm('Delete this student?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-danger">Delete</button>
    </form>
  </div>
</div>
@endsection
