@extends('users.admin.layouts.app')

@section('title', 'Create User')
@section('page-title', 'Create User')
@section('page-subtitle', 'Add a new account to the LabCentral system')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            Please review the highlighted fields and try again.
        </div>
    @endif

    <div class="card admin-card">
        <div class="card-body p-4 p-xl-5">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                @include('users.admin.user_management._form', ['user' => $user, 'roles' => $roles])
            </form>
        </div>
    </div>
@endsection
