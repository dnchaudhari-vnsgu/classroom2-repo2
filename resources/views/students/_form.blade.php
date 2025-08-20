@csrf
<div class="mb-3">
  <label class="form-label">Name</label>
  <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label class="form-label">Email</label>
  <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
  @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label class="form-label">Phone</label>
  <input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror">
  @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label class="form-label">Course</label>
  <input type="text" name="course" value="{{ old('course', $student->course ?? '') }}" class="form-control @error('course') is-invalid @enderror">
  @error('course') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">
  {{ $button ?? 'Save' }}
</button>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
