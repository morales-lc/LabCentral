@extends('users.admin.layouts.app')

@section('title', 'View User')
@section('page-title', 'View User')
@section('page-subtitle', 'Inspect a user account and current access details')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-semibold mb-1 text-dark">{{ $user->name }}</h2>
            <p class="mb-0 text-secondary">{{ ucfirst($user->role) }} account</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary px-4">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">Back</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card admin-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h3 class="h5 fw-semibold mb-1">Account details</h3>
                    <p class="mb-0 text-secondary">Core information stored in the system.</p>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @foreach ([
                            'Full name' => $user->name,
                            'User ID' => $user->user_id,
                            'Role' => ucfirst($user->role),
                            'Contact number' => $user->contact_number,
                            'Email address' => $user->email,
                            'Created at' => $user->created_at?->format('M d, Y h:i A'),
                        ] as $label => $value)
                            <div class="col-md-6">
                                <div class="account-info-card">
                                    <div class="small text-secondary">{{ $label }}</div>
                                    <div class="fw-semibold text-dark">{{ $value }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card admin-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h3 class="h5 fw-semibold mb-1">Quick actions</h3>
                    <p class="mb-0 text-secondary">Manage this account safely.</p>
                </div>
                <div class="card-body p-4">
                    <div class="vstack gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Edit profile</a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Return to list</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">Delete user</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
