@extends('layouts.index')

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>

    <!-- Cards Row -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Primary Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Warning Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Success Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">Danger Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Area Chart Example
                </div>
                <div class="card-body"><canvas id="myAreaChart" style="width:100%;height:280px;"></canvas></div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Bar Chart Example
                </div>
                <div class="card-body"><canvas id="myBarChart" style="width:100%;height:280px;"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0"><i class="fas fa-table me-1"></i>Users Table</h5>
                <small class="text-muted">Admin sees all users. User sees only their own record.</small>
            </div>
            <span id="roleBadge" class="badge text-bg-danger"></span>
        </div>
        <div class="card-body">
            <!-- Search Box -->
            <!-- <div class="mb-3">
                <input type="text" class="form-control" id="userSearch" placeholder="Search by username or email...">
            </div> -->
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTbody">
                        <tr>
                            <td colspan="4" class="text-center text-muted">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination will be inserted here by JavaScript -->
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" class="needs-validation" novalidate>
                    <input type="hidden" id="editUserId" name="id">
                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" name="username" required>
                        <div class="invalid-feedback">Username is required.</div>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="editEmail" name="email" required>
                        <div class="invalid-feedback">Valid email is required.</div>
                    </div>
                    <div class="mb-3" id="editRoleContainer">
                        <label for="editRole" class="form-label">Role</label>
                        <select class="form-select" id="editRole" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <div class="invalid-feedback">Please select a role.</div>
                    </div>
                    <div class="mb-3">
                        <label for="editPassword" class="form-label">New Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control" id="editPassword" name="password" minlength="6">
                        <div class="invalid-feedback">Min 6 characters if provided.</div>
                    </div>
                    <div class="mb-3">
                        <label for="editPasswordConfirm" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="editPasswordConfirm" name="password_confirmation" minlength="6">
                        <div class="invalid-feedback">Passwords must match.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('app.js') }}"></script>
<script>
    // Initialize charts
    function initAreaAndBarCharts() {
        try {
            const areaCtx = document.getElementById('myAreaChart');
            if (areaCtx) {
                new Chart(areaCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: ['Nov 1', 'Nov 3', 'Nov 5', 'Nov 7', 'Nov 9', 'Nov 11', 'Nov 13'],
                        datasets: [{
                            label: 'Sessions',
                            data: [10000, 30000, 20000, 25000, 22000, 28000, 35000],
                            backgroundColor: 'rgba(2,117,216,0.2)',
                            borderColor: 'rgba(2,117,216,1)',
                            pointBackgroundColor: 'rgba(2,117,216,1)',
                            fill: true,
                            tension: 0.4,
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            x: { ticks: { maxRotation: 0 } },
                            y: { beginAtZero: true }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }

            const barCtx = document.getElementById('myBarChart');
            if (barCtx) {
                new Chart(barCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['June', 'July', 'August', 'September', 'November', 'December'],
                        datasets: [{
                            label: 'Revenue',
                            backgroundColor: 'rgba(2,117,216,1)',
                            borderColor: 'rgba(2,117,216,1)',
                            data: [4215, 5312, 6251, 7841, 9821, 14984]
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        } catch (e) {
            console.warn('Chart init failed:', e);
        }
    }

    function loadChartJsThenInit() {
        if (typeof Chart !== 'undefined') {
            initAreaAndBarCharts();
            return;
        }

        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js';
        script.onload = () => {
            initAreaAndBarCharts();
        };
        script.onerror = () => {
            console.warn('Failed to load Chart.js from CDN');
        };
        document.head.appendChild(script);
    }

    window.addEventListener("DOMContentLoaded", () => {
        window.Auth.guardOnDashboard();
        window.Dashboard.render();
        window.Dashboard.initSearchListener(); // Initialize search
        loadChartJsThenInit();

        // Handle save button click
        if (document.getElementById('saveEditBtn')) {
            document.getElementById('saveEditBtn').addEventListener('click', () => {
                window.Dashboard.saveUser();
            });
        }

        // Handle form validation
        const editForm = document.getElementById('editUserForm');
        if (editForm) {
            editForm.addEventListener('submit', (e) => {
                e.preventDefault();
                window.Dashboard.saveUser();
            });
        }
    });
</script>

@endsection