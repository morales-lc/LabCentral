@extends('layouts.app')

@section('title', 'Coordinator Dashboard')
@section('user-name', 'John Doe')
@section('user-role', 'Coordinator')

@section('nav-links')
    <div class="role-nav nav nav-pills flex-nowrap overflow-auto gap-2 pb-1">
        <a class="nav-link active" href="{{ route('coordinator.dashboard') }}">Dashboard</a>
        <a class="nav-link" href="#">Inventory</a>
        <a class="nav-link" href="#">Chemical List</a>
        <a class="nav-link" href="#">Activity Log</a>
        <a class="nav-link" href="#">Report Logs</a>
        <a class="nav-link" href="{{ route('coordinator.myaccount') }}">My Account</a>
        <a class="nav-link" href="#">Approvals</a>
    </div>
@endsection

@section('content')
    <div class="coordinator-dashboard">
        <section class="hero-banner card border-0 mb-4">
            <div class="card-body p-4 p-xl-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <h2 class="h3 fw-semibold mb-2 text-dark">Dashboard Coordinator Overview</h2>
                    <p class="mb-0 text-secondary">Real-time monitoring of laboratory equipment and chemicals</p>
                </div>
                <button class="btn btn-light border px-3 px-lg-4">College Campus</button>
            </div>
        </section>

        <section class="row g-3 g-xl-4 mb-4">
            @foreach ([
                ['label' => 'Total Equipment', 'value' => '156', 'note' => '+12 from last month'],
                ['label' => 'Currently Borrowed', 'value' => '48', 'note' => '+5 from yesterday'],
                ['label' => 'Available Items', 'value' => '108', 'note' => '-5 from yesterday'],
                ['label' => 'Overdue Returns', 'value' => '3', 'note' => 'Needs attention'],
            ] as $metric)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card metric-card border-0 h-100 text-center">
                        <div class="card-body p-4">
                            <div class="h4 fw-semibold mb-1 text-dark">{{ $metric['label'] }}</div>
                            <div class="display-6 fw-semibold mb-2 text-dark">{{ $metric['value'] }}</div>
                            <div class="small text-secondary">{{ $metric['note'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="row g-4 mb-4">
            <div class="col-xl-6">
                <div class="card section-card border-0 h-100">
                    <div class="card-body p-4 p-xl-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h4 fw-semibold mb-0 text-dark">Return Status</h3>
                            <span class="text-secondary small">Current Year</span>
                        </div>
                        <div class="chart-placeholder chart-tall rounded-3"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card section-card border-0 h-100">
                    <div class="card-body p-4 p-xl-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h4 fw-semibold mb-0 text-dark">Monthly Statistics</h3>
                            <span class="text-secondary small">2025</span>
                        </div>
                        <div class="chart-placeholder chart-tall rounded-3"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card section-card border-0 mb-4">
            <div class="card-body p-4 p-xl-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h4 fw-semibold mb-0 text-dark">Reservation Request Overview</h3>
                    <a href="#" class="text-decoration-none small text-secondary">View more..</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Request ID</th>
                                <th>Student Name</th>
                                <th>Laboratory Room</th>
                                <th>Schedule</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>REQ-2025-001</td>
                                <td>Anne Santos</td>
                                <td>Chemistry Lab</td>
                                <td>Mon, 9:00 AM</td>
                                <td><span class="badge text-bg-warning">Pending</span></td>
                            </tr>
                            <tr>
                                <td>REQ-2025-002</td>
                                <td>Mark Rivera</td>
                                <td>Physics Lab</td>
                                <td>Tue, 1:30 PM</td>
                                <td><span class="badge text-bg-success">Approved</span></td>
                            </tr>
                            <tr>
                                <td>REQ-2025-003</td>
                                <td>Jessa Cruz</td>
                                <td>Biology Lab</td>
                                <td>Wed, 10:00 AM</td>
                                <td><span class="badge text-bg-secondary">Queued</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="card section-card border-0 mb-4">
            <div class="card-body p-4 p-xl-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h4 fw-semibold mb-0 text-dark">Barcode Inventory Status</h3>
                    <a href="#" class="text-decoration-none small text-secondary">View more..</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Asset Name</th>
                                <th>Barcode ID</th>
                                <th>Last Scan</th>
                                <th>Inventory Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Microscope MS-301</td>
                                <td>BC-1001</td>
                                <td>2 hours ago</td>
                                <td><span class="badge text-bg-success">In stock</span></td>
                            </tr>
                            <tr>
                                <td>Breaker Set (10pcs)</td>
                                <td>BC-1022</td>
                                <td>5 hours ago</td>
                                <td><span class="badge text-bg-warning">Borrowed</span></td>
                            </tr>
                            <tr>
                                <td>Test Tubes (20pcs)</td>
                                <td>BC-1044</td>
                                <td>1 day ago</td>
                                <td><span class="badge text-bg-danger">Overdue</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="card section-card border-0 mb-4">
            <div class="card-body p-4 p-xl-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h4 fw-semibold mb-0 text-dark">Weekly Usage Trend</h3>
                    <span class="text-secondary small">Current Month</span>
                </div>
                <div class="chart-placeholder chart-wide rounded-3"></div>
            </div>
        </section>

        <section class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="card section-card border-0 h-100">
                    <div class="card-body p-4 p-xl-5">
                        <h3 class="h4 fw-semibold mb-4 text-dark">Recent Activity</h3>

                        <div class="vstack gap-2">
                            @foreach ([
                                ['text' => 'John Doe borrowed Microscope MS-301', 'time' => '2 hours ago', 'status' => 'Approved'],
                                ['text' => 'Jane Smith returned Breaker Set (10pcs)', 'time' => '5 hours ago', 'status' => 'Completed'],
                                ['text' => 'Mike Johnson borrowed Test Tubes (20pcs)', 'time' => '1 day ago', 'status' => 'Active'],
                                ['text' => 'Sarah Williams returned Bunsen Burner', 'time' => '1 day ago', 'status' => 'Completed'],
                                ['text' => 'Robert Brown borrowed Petri Dishes (25pcs)', 'time' => '2 days ago', 'status' => 'Overdue'],
                            ] as $activity)
                                <div class="activity-item d-flex align-items-center justify-content-between gap-3">
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $activity['text'] }}</div>
                                        <div class="small text-secondary">{{ $activity['time'] }}</div>
                                    </div>
                                    <span class="badge text-bg-light border text-secondary">{{ $activity['status'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card section-card border-0 h-100">
                    <div class="card-body p-4 p-xl-5">
                        <h3 class="h4 fw-semibold mb-4 text-dark">Laboratory Status</h3>

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <span class="text-dark">Available Labs</span>
                            <span class="fw-semibold text-dark">3 / 4</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <span class="text-dark">Active Bookings</span>
                            <span class="fw-semibold text-dark">12</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-3">
                            <span class="text-dark">Total Capacity</span>
                            <span class="fw-semibold text-dark">170 students</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card footer-banner border-0">
            <div class="card-body p-4 p-xl-5">
                <h3 class="h4 fw-semibold mb-2 text-dark">Centralize Science Laboratory Management System</h3>
                <p class="mb-0 text-secondary">Lourdes College Inc. &copy; 2025. All rights reserved</p>
            </div>
        </section>
    </div>
@endsection

