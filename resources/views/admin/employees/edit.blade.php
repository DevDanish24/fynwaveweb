@extends('admin.include.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Employee - {{ $employee->username }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}" required>
        </div>
        <div class="mb-3">
            <label>Designation <span class="text-danger">*</span></label>
            <select name="designation" class="form-control" required>
                <option value="">-- Select Designation --</option>
                <option value="fm" {{ $employee->designation == 'fm' ? 'selected' : '' }}>Fund Manager</option>
                <option value="um" {{ $employee->designation == 'um' ? 'selected' : '' }}>User Manager</option>
                <option value="sm" {{ $employee->designation == 'sm' ? 'selected' : '' }}>Settings Manager</option>
                <option value="cm" {{ $employee->designation == 'cm' ? 'selected' : '' }}>Commission Manager</option>
                <option value="spm" {{ $employee->designation == 'spm' ? 'selected' : '' }}>Support Manager</option>
            </select>
        </div>

        <div class="mb-3">
            <label>New Password <small>(Leave blank to keep current)</small></label>
            <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
