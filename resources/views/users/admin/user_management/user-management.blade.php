@extends('users.admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')
@section('page-subtitle', 'Create, review, update, and remove system users')

@section('content')
    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">{{ session('status') }}</div>
    @endif

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-semibold mb-1 text-dark">Manage users</h2>
            <p class="mb-0 text-secondary">Keep staff, instructors, and students organized in one place.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary px-4">Add User</a>
    </div>

    <div class="row g-3 g-xl-4 mb-4">
        @foreach ([
            ['label' => 'Total users', 'value' => $stats['total']],
            ['label' => 'Admins', 'value' => $stats['admins']],
            ['label' => 'Staff', 'value' => $stats['staff']],
            ['label' => 'Students', 'value' => $stats['students']],
        ] as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card admin-card h-100">
                    <div class="card-body">
                        <div class="small text-uppercase text-secondary mb-2">{{ $stat['label'] }}</div>
                        <div class="h2 fw-semibold mb-0 text-dark">{{ $stat['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card admin-card">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h3 class="h5 fw-semibold mb-1">User directory</h3>
                    <p class="mb-0 text-secondary">All registered accounts with their current access level.</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm">Export</button>
                    <button class="btn btn-outline-secondary btn-sm">Filter</button>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">User</th>
                            <th scope="col">User ID</th>
                            <th scope="col">Role</th>
                            <th scope="col">Contact</th>
                            <th scope="col">Email</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                    <div class="small text-secondary">Created {{ $user->created_at?->format('M d, Y') }}</div>
                                </td>
                                <td>{{ $user->user_id }}</td>
                                <td><span class="badge rounded-pill text-bg-light border text-dark text-capitalize">{{ $user->role }}</span></td>
                                <td>{{ $user->contact_number }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-secondary">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
