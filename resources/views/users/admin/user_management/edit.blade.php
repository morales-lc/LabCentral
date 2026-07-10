@extends('users.admin.layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('page-subtitle', 'Update user details and security settings')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            Please review the highlighted fields and try again.
        </div>
    @endif

    <div class="card admin-card">
        <div class="card-body p-4 p-xl-5">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('users.admin.user_management._form', ['user' => $user, 'roles' => $roles])
            </form>
        </div>
    </div>
@endsection
