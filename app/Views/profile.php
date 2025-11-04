<?php $page_title = "My Profile - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">My Profile</h1>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <div><?= $error ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <!-- Profile Summary Card -->
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                    <h4><?= $user['name'] ?></h4>
                    <p class="text-muted"><?= $user['email'] ?></p>
                    
                    <?php if ($user['blood_type']): ?>
                        <div class="blood-badge mb-3 fs-6">
                            Blood Type: <?= $user['blood_type'] ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2">
                        <span class="badge bg-success fs-6 p-2">
                            <i class="fas fa-heart me-1"></i>Blood Donor
                        </span>
                        <span class="badge bg-info fs-6 p-2">
                            <i class="fas fa-hand-holding-medical me-1"></i>Can Request Blood
                        </span>
                    </div>
                    
                    <hr>
                    
                    <div class="text-start">
                        <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong><br>
                        <?= $user['phone'] ?: 'Not provided' ?></p>
                        
                        <p><strong><i class="fas fa-city me-2"></i>City:</strong><br>
                        <?= $user['city'] ?: 'Not provided' ?></p>
                        
                        <p><strong><i class="fas fa-calendar me-2"></i>Member since:</strong><br>
                        <?= date('M j, Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Edit Profile Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('profile/update') ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= old('name', $user['name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= old('email', $user['email']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="blood_type" class="form-label">Blood Type *</label>
                                <select class="form-select" id="blood_type" name="blood_type" required>
                                    <option value="">Select Blood Type</option>
                                    <?php foreach ($blood_types as $type): ?>
                                        <option value="<?= $type ?>" 
                                            <?= old('blood_type', $user['blood_type']) == $type ? 'selected' : '' ?>>
                                            <?= $type ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= old('phone', $user['phone']) ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       value="<?= old('city', $user['city']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?= old('address', $user['address']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="health_info" class="form-label">Health Information</label>
                            <textarea class="form-control" id="health_info" name="health_info" rows="3" 
                                      placeholder="Any relevant health information (optional)"><?= old('health_info', $user['health_info']) ?></textarea>
                            <div class="form-text">This information is kept confidential and only used for donation matching.</div>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>About Your Account</h6>
                            <p class="mb-0">As a registered user, you can both donate blood and request blood when needed.</p>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-blood">
                                <i class="fas fa-save me-1"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Activity Summary -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">My Activity Summary</h5>
                </div>
                <div class="card-body text-center">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h3 class="text-primary"><?= $donation_stats['total_donations'] ?? 0 ?></h3>
                            <p class="text-muted">Blood Donations</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-success"><?= $request_stats['total_requests'] ?? 0 ?></h3>
                            <p class="text-muted">Blood Requests</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-info">
                                <?= isset($donation_stats['last_donation']) && $donation_stats['last_donation'] ? date('M j, Y', strtotime($donation_stats['last_donation'])) : 'Never' ?>
                            </h3>
                            <p class="text-muted">Last Donation</p>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?= base_url('donations') ?>" class="btn btn-outline-primary me-2">
                            <i class="fas fa-history me-1"></i>Donation History
                        </a>
                        <a href="<?= base_url('requests') ?>" class="btn btn-outline-success">
                            <i class="fas fa-list me-1"></i>Request History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('includes/footer') ?>