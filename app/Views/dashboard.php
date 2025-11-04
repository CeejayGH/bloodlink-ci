<?php $page_title = "Dashboard - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="card-title">Welcome back, <?= session()->get('user_name') ?>! 👋</h2>
                            <p class="card-text">
                                <?php if ($is_admin): ?>
                                    You have <?= $pending_requests ?> pending blood requests to review.
                                <?php else: ?>
                                    Thank you for being part of our blood donation community! You can both donate blood and request blood when needed.
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="fas fa-tint" style="font-size: 4rem; opacity: 0.7;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <?php if ($is_admin): ?>
            <!-- Admin Stats -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Users</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $total_users ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Requests</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $total_requests ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hand-holding-medical fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Requests</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $pending_requests ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Donations</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $total_donations ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hand-holding-heart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- User Stats -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">My Requests</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $user_requests ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hand-holding-medical fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">My Donations</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $user_donations ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hand-holding-heart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Requests</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $pending_user_requests ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-info text-uppercase mb-1">Local Donors</div>
                                <div class="h5 mb-0 fw-bold text-gray-800"><?= $available_donors ?></div>
                                <div class="text-xs text-muted">In <?= $user_city ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Requests and Quick Actions -->
    <div class="row">
        <!-- Recent Requests -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Blood Requests</h5>
                    <a href="<?= $is_admin ? base_url('admin/requests') : base_url('requests') ?>" class="btn btn-blood btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_requests)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <?php if ($is_admin): ?>
                                            <th>Requester</th>
                                        <?php endif; ?>
                                        <th>Patient</th>
                                        <th>Blood Type</th>
                                        <th>Units</th>
                                        <th>Urgency</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <?php if (!$is_admin): ?>
                                            <th>Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_requests as $request): ?>
                                        <tr>
                                            <?php if ($is_admin): ?>
                                                <td><?= $request['requester_name'] ?></td>
                                            <?php endif; ?>
                                            <td><?= $request['patient_name'] ?></td>
                                            <td><span class="blood-badge"><?= $request['blood_type'] ?></span></td>
                                            <td><?= $request['units_required'] ?></td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    $request['urgency'] == 'critical' ? 'danger' : 
                                                           ($request['urgency'] == 'high' ? 'warning' : 'info'); 
                                                ?>">
                                                    <?= ucfirst($request['urgency']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    $request['status'] == 'approved' ? 'success' : 
                                                           ($request['status'] == 'pending' ? 'warning' : 'secondary'); 
                                                ?>">
                                                    <?= ucfirst($request['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M j, Y', strtotime($request['created_at'])) ?></td>
                                            <?php if (!$is_admin): ?>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                                            data-bs-toggle="modal" data-bs-target="#requestDetailsModal<?= $request['id'] ?>">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            <?php endif; ?>
                                        </tr>

                                        <?php if (!$is_admin): ?>
                                        <!-- Request Details Modal -->
                                        <div class="modal fade" id="requestDetailsModal<?= $request['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Request Details</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <p><strong>Patient Name:</strong><br><?= $request['patient_name'] ?></p>
                                                                <p><strong>Blood Type:</strong><br><span class="blood-badge"><?= $request['blood_type'] ?></span></p>
                                                                <p><strong>Units Required:</strong><br><?= $request['units_required'] ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p><strong>Urgency:</strong><br>
                                                                    <span class="badge bg-<?= 
                                                                        $request['urgency'] == 'critical' ? 'danger' : 
                                                                               ($request['urgency'] == 'high' ? 'warning' : 'info'); 
                                                                    ?>">
                                                                        <?= ucfirst($request['urgency']) ?>
                                                                    </span>
                                                                </p>
                                                                <p><strong>Status:</strong><br>
                                                                    <span class="badge bg-<?= 
                                                                        $request['status'] == 'approved' ? 'success' : 
                                                                               ($request['status'] == 'pending' ? 'warning' : 'secondary'); 
                                                                    ?>">
                                                                        <?= ucfirst($request['status']) ?>
                                                                    </span>
                                                                </p>
                                                                <p><strong>Created:</strong><br><?= date('M j, Y g:i A', strtotime($request['created_at'])) ?></p>
                                                            </div>
                                                        </div>
                                                        
                                                        <?php if (!empty($request['hospital_name'])): ?>
                                                            <p><strong>Hospital:</strong><br><?= $request['hospital_name'] ?></p>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($request['location'])): ?>
                                                            <p><strong>Location:</strong><br><?= $request['location'] ?></p>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($request['contact_number'])): ?>
                                                            <p><strong>Contact:</strong><br><?= $request['contact_number'] ?></p>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($request['description'])): ?>
                                                            <p><strong>Description:</strong><br><?= nl2br($request['description']) ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <?php if ($request['status'] == 'pending'): ?>
                                                            <a href="<?= base_url('blood_requests/edit/' . $request['id']) ?>" class="btn btn-blood">Edit Request</a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No blood requests found.</p>
                            <?php if (!$is_admin): ?>
                                <a href="<?= base_url('blood_requests') ?>" class="btn btn-blood">Create Your First Request</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if ($is_admin): ?>
                            <a href="<?= base_url('admin/requests') ?>" class="btn btn-outline-primary text-start">
                                <i class="fas fa-list me-2"></i>Manage Requests
                            </a>
                            <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-success text-start">
                                <i class="fas fa-users me-2"></i>Manage Users
                            </a>
                            <a href="<?= base_url('admin/donations') ?>" class="btn btn-outline-info text-start">
                                <i class="fas fa-chart-bar me-2"></i>View Statistics
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('blood_requests') ?>" class="btn btn-outline-primary text-start">
                                <i class="fas fa-plus-circle me-2"></i>New Blood Request
                            </a>
                            <a href="<?= base_url('search_donors') ?>" class="btn btn-outline-success text-start">
                                <i class="fas fa-search me-2"></i>Search Donors
                            </a>
                            <a href="<?= base_url('donations') ?>" class="btn btn-outline-info text-start">
                                <i class="fas fa-hand-holding-heart me-2"></i>Record Donation
                            </a>
                            <a href="<?= base_url('profile') ?>" class="btn btn-outline-warning text-start">
                                <i class="fas fa-user me-2"></i>Update Profile
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Community Info for Regular Users -->
                    <?php if (!$is_admin): ?>
                        <div class="mt-4 p-3 bg-light rounded">
                            <h6>Community Impact</h6>
                            <p class="small mb-2">As a registered user, you can both request blood when needed and donate to help others in your community.</p>
                            <div class="d-grid gap-1">
                                <span class="badge bg-success">✓ Can Donate Blood</span>
                                <span class="badge bg-info">✓ Can Request Blood</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('includes/footer') ?>