@extends('layouts.admin-layout')

@section('content')
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="mb-0 fw-bold">Edit User</h5>
    </div>
    <div class="card-body px-4 pb-4">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="first_name" class="form-label small fw-semibold">First Name</label>
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required maxlength="65">
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="last_name" class="form-label small fw-semibold">Last Name</label>
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required maxlength="65">
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label small fw-semibold">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required maxlength="15">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="user_type" class="form-label small fw-semibold">Account Type</label>
                    <select class="form-select @error('user_type') is-invalid @enderror" id="user_type" name="user_type" required>
                        <option value="1" {{ old('user_type', $user->user_type) == 1 ? 'selected' : '' }}>Admin</option>
                        <option value="2" {{ old('user_type', $user->user_type) == 2 ? 'selected' : '' }}>HR</option>
                        <option value="3" {{ old('user_type', $user->user_type) == 3 ? 'selected' : '' }}>Employee</option>
                    </select>
                    @error('user_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gender" class="form-label small fw-semibold">Gender</label>
                    <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                        <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="race" class="form-label small fw-semibold">Race</label>
                    <input type="text" class="form-control @error('race') is-invalid @enderror" id="race" name="race" value="{{ old('race', $user->race) }}" required maxlength="25">
                    @error('race')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="religion" class="form-label small fw-semibold">Religion</label>
                    <input type="text" class="form-control @error('religion') is-invalid @enderror" id="religion" name="religion" value="{{ old('religion', $user->religion) }}" required maxlength="25">
                    @error('religion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="dob" class="form-label small fw-semibold">Date of Birth</label>
                    <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob', $user->dob ? $user->dob->format('Y-m-d') : '') }}" required>
                    @error('dob')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="address" class="form-label small fw-semibold">Address</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users') }}" class="btn btn-light btn-sm px-3">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
