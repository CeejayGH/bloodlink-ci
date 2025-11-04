<?php $page_title = "Manage Users - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Manage Users</h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary">
                        Total Users: <?= count($users) ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Users</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Blood Type</th>
                            <th>City</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Requests</th>
                            <th>Donations</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle me-2 text-muted"></i>
                                        <?= $user['name'] ?>
                                        <?php if ($user['is_donor']): ?>
                                            <span class="badge bg-success ms-2" data-bs-toggle="tooltip" title="Blood Donor">
                                                <i class="fas fa-heart"></i>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?= $user['email'] ?></td>
                                <td>
                                    <?php if ($user['blood_type']): ?>
                                        <span class="blood-badge"><?= $user['blood_type'] ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $user['city'] ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : 'primary' ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $user['status'] == 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($user['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= $user['request_count'] ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?= $user['donation_count'] ?></span>
                                </td>
                                <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#userModal<?= $user['id'] ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <?php if ($user['role'] != 'admin'): ?>
                                            <?php if ($user['status'] == 'active'): ?>
                                                <a href="<?= base_url('admin/users/deactivate/' . $user['id']) ?>" 
                                                   class="btn btn-outline-warning" 
                                                   onclick="return confirm('Deactivate this user?')">
                                                    <i class="fas fa-pause"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= base_url('admin/users/activate/' . $user['id']) ?>" 
                                                   class="btn btn-outline-success">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" 
                                               class="btn btn-outline-danger" 
                                               onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>

                            <!-- User Details Modal -->
                            <div class="modal fade" id="userModal<?= $user['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">User Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Personal Information</h6>
                                                    <p><strong>Name:</strong> <?= $user['name'] ?></p>
                                                    <p><strong>Email:</strong> <?= $user['email'] ?></p>
                                                    <p><strong>Phone:</strong> <?= $user['phone'] ?: 'Not provided' ?></p>
                                                    <p><strong>Blood Type:</strong> 
                                                        <?php if ($user['blood_type']): ?>
                                                            <span class="blood-badge"><?= $user['blood_type'] ?></span>
                                                        <?php else: ?>
                                                            Not specified
                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Account Information</h6>
                                                    <p><strong>Role:</strong> 
                                                        <span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : 'primary' ?>">
                                                            <?= ucfirst($user['role']) ?>
                                                        </span>
                                                    </p>
                                                    <p><strong>Status:</strong> 
                                                        <span class="badge bg-<?= $user['status'] == 'active' ? 'success' : 'secondary' ?>">
                                                            <?= ucfirst($user['status']) ?>
                                                        </span>
                                                    </p>
                                                    <p><strong>Donor Status:</strong> 
                                                        <?php if ($user['is_donor']): ?>
                                                            <span class="badge bg-success">Registered Donor</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Not a Donor</span>
                                                        <?php endif; ?>
                                                    </p>
                                                    <p><strong>Registered:</strong> <?= date('M j, Y g:i A', strtotime($user['created_at'])) ?></p>
                                                </div>
                                            </div>
                                            
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p><strong>City:</strong> <?= $user['city'] ?: 'Not provided' ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Last Donation:</strong> 
                                                        <?= $user['last_donation_date'] ? 
                                                            date('M j, Y', strtotime($user['last_donation_date'])) : 'Never' ?>
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            <?php if ($user['address']): ?>
                                                <p><strong>Address:</strong> <?= $user['address'] ?></p>
                                            <?php endif; ?>
                                            
                                            <?php if ($user['health_info']): ?>
                                                <p><strong>Health Information:</strong> <?= $user['health_info'] ?></p>
                                            <?php endif; ?>
                                            
                                            <hr>
                                            
                                            <div class="row text-center">
                                                <div class="col-md-4">
                                                    <h4 class="text-primary"><?= $user['request_count'] ?></h4>
                                                    <p class="text-muted">Blood Requests</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <h4 class="text-success"><?= $user['donation_count'] ?></h4>
                                                    <p class="text-muted">Donations</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <h4 class="text-info">
                                                        <?= $user['last_donation_date'] ? 'Active' : 'New' ?>
                                                    </h4>
                                                    <p class="text-muted">Donor Status</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->include('includes/footer') ?>