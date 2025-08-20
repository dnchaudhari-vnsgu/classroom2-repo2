@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Student</h2>
<form action="{{ route('students.update', $student) }}" method="POST" class="card card-body shadow-sm">
  @method('PUT')
  @include('students._form', ['button' => 'Update'])
</form>
@endsection
