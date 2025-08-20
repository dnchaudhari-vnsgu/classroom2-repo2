@extends('layouts.app')

@section('content')
<h2 class="mb-3">Add Student</h2>
<form action="{{ route('students.store') }}" method="POST" class="card card-body shadow-sm">
  @include('students._form', ['button' => 'Create'])
</form>
@endsection
