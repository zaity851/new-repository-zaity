@extends('layouts.admin-layout')

@section('content')
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">User Management</h5>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
            <i class="cil-user-plus me-1"></i> Add New User
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0">
                <thead class="table-light text-body-secondary small fw-semibold text-uppercase">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md border me-3 d-flex align-items-center justify-content-center bg-light">
                                    <i class="cil-user text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $user->first_name }} {{ $user->last_name }}</div>
                                    <div class="small text-body-secondary">ID: {{ $user->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->user_type == 1)
                                <span class="badge bg-danger-subtle text-danger border border-danger">Admin</span>
                            @elseif($user->user_type == 2)
                                <span class="badge bg-info-subtle text-info border border-info">HR</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success">Employee</span>
                            @endif
                        </td>
                        <td>{{ ucfirst($user->gender ?? 'N/A') }}</td>
                        <td>{{ $user->dob ? $user->dob->format('M d, Y') : 'N/A' }}</td>
                        <td class="text-end pe-4">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-info border-0" title="Edit">
                                    <i class="cil-pencil"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Delete">
                                        <i class="cil-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 py-3">
        <div class="small text-body-secondary text-end">
            Total Users: {{ $users->count() }}
        </div>
    </div>
</div>
@endsection
