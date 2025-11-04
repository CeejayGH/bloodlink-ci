<?php $page_title = "Manage Blood Requests - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Manage Blood Requests</h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-warning">
                        Pending: <?= $pending_count ?>
                    </button>
                    <button type="button" class="btn btn-outline-danger">
                        Critical: <?= $critical_count ?>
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
            <h5 class="mb-0">All Blood Requests</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Requester</th>
                            <th>Patient</th>
                            <th>Blood Type</th>
                            <th>Units</th>
                            <th>Urgency</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr class="<?= 
                                $request['urgency'] == 'critical' ? 'table-danger' : 
                                       ($request['urgency'] == 'high' ? 'table-warning' : ''); 
                            ?>">
                                <td>
                                    <div>
                                        <strong><?= $request['requester_name'] ?></strong>
                                        <br>
                                        <small class="text-muted"><?= $request['email'] ?></small>
                                    </div>
                                </td>
                                <td><?= $request['patient_name'] ?></td>
                                <td><span class="blood-badge"><?= $request['blood_type'] ?></span></td>
                                <td><?= $request['units_required'] ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $request['urgency'] == 'critical' ? 'danger' : 
                                               ($request['urgency'] == 'high' ? 'warning' : 
                                               ($request['urgency'] == 'medium' ? 'info' : 'secondary')); 
                                    ?>">
                                        <?= ucfirst($request['urgency']) ?>
                                    </span>
                                </td>
                                <td><?= $request['location'] ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $request['status'] == 'approved' ? 'success' : 
                                               ($request['status'] == 'pending' ? 'warning' : 
                                               ($request['status'] == 'fulfilled' ? 'info' : 'secondary')); 
                                    ?>">
                                        <?= ucfirst($request['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('M j, Y', strtotime($request['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#requestModal<?= $request['id'] ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <?php if ($request['status'] == 'pending'): ?>
                                            <a href="<?= base_url('admin/requests/approve/' . $request['id']) ?>" 
                                               class="btn btn-outline-success"
                                               onclick="return confirm('Approve this blood request?')">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="<?= base_url('admin/requests/reject/' . $request['id']) ?>" 
                                               class="btn btn-outline-danger"
                                               onclick="return confirm('Reject this blood request?')">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        <?php elseif ($request['status'] == 'approved'): ?>
                                            <a href="<?= base_url('admin/requests/fulfill/' . $request['id']) ?>" 
                                               class="btn btn-outline-info"
                                               onclick="return confirm('Mark this request as fulfilled?')">
                                                <i class="fas fa-check-double"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>

                            <!-- Request Details Modal -->
                            <div class="modal fade" id="requestModal<?= $request['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Blood Request Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Patient Information</h6>
                                                    <p><strong>Patient Name:</strong> <?= $request['patient_name'] ?></p>
                                                    <p><strong>Blood Type:</strong> <span class="blood-badge"><?= $request['blood_type'] ?></span></p>
                                                    <p><strong>Units Required:</strong> <?= $request['units_required'] ?></p>
                                                    <p><strong>Urgency:</strong> 
                                                        <span class="badge bg-<?= 
                                                            $request['urgency'] == 'critical' ? 'danger' : 
                                                                   ($request['urgency'] == 'high' ? 'warning' : 'info'); 
                                                        ?>">
                                                            <?= ucfirst($request['urgency']) ?>
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Requester Information</h6>
                                                    <p><strong>Name:</strong> <?= $request['requester_name'] ?></p>
                                                    <p><strong>Email:</strong> <?= $request['email'] ?></p>
                                                    <p><strong>Phone:</strong> <?= $request['phone'] ?></p>
                                                    <p><strong>Status:</strong> 
                                                        <span class="badge bg-<?= 
                                                            $request['status'] == 'approved' ? 'success' : 
                                                                   ($request['status'] == 'pending' ? 'warning' : 'secondary'); 
                                                        ?>">
                                                            <?= ucfirst($request['status']) ?>
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <?php if ($request['hospital_name']): ?>
                                                        <p><strong>Hospital/Clinic:</strong> <?= $request['hospital_name'] ?></p>
                                                    <?php endif; ?>
                                                    <p><strong>Location:</strong> <?= $request['location'] ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Contact Number:</strong> <?= $request['contact_number'] ?></p>
                                                    <p><strong>Request Date:</strong> <?= date('M j, Y g:i A', strtotime($request['created_at'])) ?></p>
                                                </div>
                                            </div>
                                            
                                            <?php if ($request['description']): ?>
                                                <div class="mt-3">
                                                    <h6>Additional Information</h6>
                                                    <div class="border rounded p-3 bg-light">
                                                        <?= nl2br($request['description']) ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="mt-4">
                                                <h6>Quick Actions</h6>
                                                <div class="d-flex gap-2">
                                                    <?php if ($request['status'] == 'pending'): ?>
                                                        <a href="<?= base_url('admin/requests/approve/' . $request['id']) ?>" 
                                                           class="btn btn-success btn-sm"
                                                           onclick="return confirm('Approve this blood request?')">
                                                            <i class="fas fa-check me-1"></i>Approve
                                                        </a>
                                                        <a href="<?= base_url('admin/requests/reject/' . $request['id']) ?>" 
                                                           class="btn btn-danger btn-sm"
                                                           onclick="return confirm('Reject this blood request?')">
                                                            <i class="fas fa-times me-1"></i>Reject
                                                        </a>
                                                    <?php elseif ($request['status'] == 'approved'): ?>
                                                        <a href="<?= base_url('admin/requests/fulfill/' . $request['id']) ?>" 
                                                           class="btn btn-info btn-sm"
                                                           onclick="return confirm('Mark this request as fulfilled?')">
                                                            <i class="fas fa-check-double me-1"></i>Mark as Fulfilled
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <a href="<?= base_url('search_donors?blood_type=' . $request['blood_type'] . '&city=' . urlencode($request['location'])) ?>" 
                                                       class="btn btn-primary btn-sm" target="_blank">
                                                        <i class="fas fa-search me-1"></i>Find Donors
                                                    </a>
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