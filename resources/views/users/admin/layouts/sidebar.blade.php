<aside class="offcanvas offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="adminSidebarLabel">LabCentral</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body p-0 d-flex flex-column">
        <div class="p-4 border-bottom">
            <a href="#" class="d-flex align-items-center text-decoration-none gap-3">
                <img src="{{ asset('images/pnglogo.png') }}" alt="LabCentral logo" class="rounded-3 bg-white border" style="width: 48px; height: 48px; object-fit: contain;">
                <div>
                    <div class="fw-semibold text-dark">LabCentral</div>
                    <small class="text-secondary">Admin Dashboard</small>
                </div>
            </a>
        </div>

        <nav class="nav nav-pills flex-column gap-1 p-3">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} rounded-3 py-2 px-3" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} rounded-3 py-2 px-3" href="{{ route('admin.users.index') }}">User Management</a>
            <a class="nav-link rounded-3 py-2 px-3" href="#">Laboratory</a>
            <a class="nav-link rounded-3 py-2 px-3" href="#">Requests</a>
            <a class="nav-link rounded-3 py-2 px-3" href="#">Reports</a>
            <a class="nav-link rounded-3 py-2 px-3" href="#">Settings</a>
        </nav>

        <div class="mt-auto p-3 border-top">
            <div class="rounded-4 bg-light p-3">
                <div class="small text-secondary">Signed in as</div>
                <div class="fw-semibold text-dark">Administrator</div>
            </div>
        </div>
    </div>
</aside>
