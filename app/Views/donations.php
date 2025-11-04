<?php $page_title = "My Donations - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">My Donations</h1>
                <button type="button" class="btn btn-blood" data-bs-toggle="modal" data-bs-target="#recordDonationModal">
                    <i class="fas fa-plus me-1"></i>Record Donation
                </button>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Donation History</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($donations)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Blood Type</th>
                                        <th>Units</th>
                                        <th>Health Screening</th>
                                        <th>Associated Request</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($donations as $donation): ?>
                                        <tr>
                                            <td><?= date('M j, Y', strtotime($donation['donation_date'])) ?></td>
                                            <td><span class="blood-badge"><?= $donation['blood_type'] ?></span></td>
                                            <td><?= $donation['units_donated'] ?></td>
                                            <td>
                                                <?php if ($donation['health_screening']): ?>
                                                    <span class="badge bg-success">Passed</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Not specified</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($donation['patient_name'])): ?>
                                                    <?= $donation['patient_name'] ?>
                                                <?php else: ?>
                                                    <span class="text-muted">General donation</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    $donation['status'] == 'completed' ? 'success' : 
                                                           ($donation['status'] == 'scheduled' ? 'warning' : 'secondary'); 
                                                ?>">
                                                    <?= ucfirst($donation['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($donation['notes']): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-info" 
                                                            data-bs-toggle="tooltip" data-bs-title="<?= $donation['notes'] ?>">
                                                        <i class="fas fa-info-circle"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-hand-holding-heart fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No Donations Recorded</h4>
                            <p class="text-muted">You haven't recorded any blood donations yet.</p>
                            <button type="button" class="btn btn-blood" data-bs-toggle="modal" data-bs-target="#recordDonationModal">
                                Record Your First Donation
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Record Donation Modal -->
<div class="modal fade" id="recordDonationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Blood Donation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= base_url('donations/record') ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="blood_type" class="form-label">Blood Type *</label>
                        <select class="form-select" id="blood_type" name="blood_type" required>
                            <option value="">Select Blood Type</option>
                            <?php foreach ($blood_types as $type): ?>
                                <option value="<?= $type ?>"><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="units_donated" class="form-label">Units Donated *</label>
                        <select class="form-select" id="units_donated" name="units_donated" required>
                            <option value="1">1 Unit</option>
                            <option value="2">2 Units</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="donation_date" class="form-label">Donation Date *</label>
                        <input type="date" class="form-control" id="donation_date" name="donation_date" 
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="health_screening" class="form-label">Health Screening Results</label>
                        <textarea class="form-control" id="health_screening" name="health_screening" 
                                  rows="3" placeholder="Any health screening notes (optional)"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control" id="notes" name="notes" 
                                  rows="2" placeholder="Any additional notes about the donation (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-blood">Record Donation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->include('includes/footer') ?>