@php
    $isEdit = isset($user) && $user->exists;
@endphp

<div class="row g-3">
    <div class="col-lg-6">
        <label for="name" class="form-label fw-medium">Full Name</label>
        <input type="text" id="name" name="name" class="form-control admin-form-control" value="{{ old('name', $user->name ?? '') }}" placeholder="Enter full name" required>
    </div>

    <div class="col-lg-6">
        <label for="user_id" class="form-label fw-medium">User ID</label>
        <input type="text" id="user_id" name="user_id" class="form-control admin-form-control" value="{{ old('user_id', $user->user_id ?? '') }}" placeholder="e.g. ADM-0001" required>
    </div>

    <div class="col-lg-6">
        <label for="role" class="form-label fw-medium">Role</label>
        <select id="role" name="role" class="form-select admin-form-control" required>
            <option value="" disabled {{ old('role', $user->role ?? '') === '' ? 'selected' : '' }}>Select role</option>
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? '') === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-6">
        <label for="contact_number" class="form-label fw-medium">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number" class="form-control admin-form-control" value="{{ old('contact_number', $user->contact_number ?? '') }}" placeholder="09XXXXXXXXX" required>
    </div>

    <div class="col-12">
        <label for="email" class="form-label fw-medium">Email Address</label>
        <input type="email" id="email" name="email" class="form-control admin-form-control" value="{{ old('email', $user->email ?? '') }}" placeholder="name@lccdo.edu.ph" required>
    </div>

    <div class="col-lg-6">
        <label for="password" class="form-label fw-medium">{{ $isEdit ? 'New Password' : 'Password' }}</label>
        <input type="password" id="password" name="password" class="form-control admin-form-control" placeholder="{{ $isEdit ? 'Leave blank to keep current password' : 'Enter password' }}" @unless($isEdit) required @endunless>
    </div>

    <div class="col-lg-6">
        <label for="password_confirmation" class="form-label fw-medium">{{ $isEdit ? 'Confirm New Password' : 'Confirm Password' }}</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control admin-form-control" placeholder="Re-enter password" @unless($isEdit) required @endunless>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
    <button type="submit" class="btn btn-primary px-4">{{ $isEdit ? 'Update User' : 'Create User' }}</button>
</div>
