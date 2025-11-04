<?php $page_title = "My Blood Requests - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<style>
.modal {
    backface-visibility: hidden;
    transform: translateZ(0);
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">My Blood Requests</h1>
                <a href="<?= base_url('blood_requests') ?>" class="btn btn-blood">
                    <i class="fas fa-plus me-1"></i>New Request
                </a>
            </div>
        </div>
    </div>

    <!-- Tabs for Sent and Received Requests -->
    <div class="row">
        <div class="col-12">
            <ul class="nav nav-tabs mb-4" id="requestsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="sent-tab" data-bs-toggle="tab" data-bs-target="#sent" type="button" role="tab">
                        Sent Requests
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="received-tab" data-bs-toggle="tab" data-bs-target="#received" type="button" role="tab">
                        Received Requests
                        <?php if ($received_requests_count > 0): ?>
                            <span class="badge bg-danger ms-1"><?= $received_requests_count ?></span>
                        <?php endif; ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                        General Requests
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="requestsTabContent">
                <!-- Sent Requests Tab -->
                <div class="tab-pane fade show active" id="sent" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Requests You Sent to Donors</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($sent_requests)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>To Donor</th>
                                                <th>Patient Name</th>
                                                <th>Blood Type</th>
                                                <th>Units</th>
                                                <th>Urgency</th>
                                                <th>Status</th>
                                                <th>Date Sent</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($sent_requests as $request): ?>
                                                <tr>
                                                    <td><?= esc($request['donor_name']) ?></td>
                                                    <td><?= esc($request['patient_name']) ?></td>
                                                    <td><span class="blood-badge"><?= esc($request['blood_type']) ?></span></td>
                                                    <td><?= (int)$request['units_required'] ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= 
                                                            $request['urgency'] == 'critical' ? 'danger' : 
                                                                   ($request['urgency'] == 'high' ? 'warning' : 
                                                                   ($request['urgency'] == 'medium' ? 'info' : 'secondary')); 
                                                        ?>">
                                                            <?= ucfirst($request['urgency']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?= 
                                                            $request['status'] == 'approved' ? 'success' : 
                                                                   ($request['status'] == 'pending' ? 'warning' : 
                                                                   ($request['status'] == 'rejected' ? 'danger' : 'secondary')); 
                                                        ?>">
                                                            <?= ucfirst($request['status']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= date('M j, Y', strtotime($request['created_at'])) ?></td>
                                                    <td>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-primary view-sent-details"
                                                                data-request='<?= json_encode($request) ?>'
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#sentRequestModal">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-paper-plane fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted">No Sent Requests</h4>
                                    <p class="text-muted">You haven't sent any blood requests to donors yet.</p>
                                    <a href="<?= base_url('search_donors') ?>" class="btn btn-blood">Find Donors</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Received Requests Tab -->
                <div class="tab-pane fade" id="received" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Requests You Received</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($received_requests)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>From</th>
                                                <th>Patient Name</th>
                                                <th>Blood Type</th>
                                                <th>Units</th>
                                                <th>Urgency</th>
                                                <th>Date Received</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($received_requests as $request): ?>
                                                <tr>
                                                    <td><?= esc($request['requester_name']) ?></td>
                                                    <td><?= esc($request['patient_name']) ?></td>
                                                    <td><span class="blood-badge"><?= esc($request['blood_type']) ?></span></td>
                                                    <td><?= (int)$request['units_required'] ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= 
                                                            $request['urgency'] == 'critical' ? 'danger' : 
                                                                   ($request['urgency'] == 'high' ? 'warning' : 
                                                                   ($request['urgency'] == 'medium' ? 'info' : 'secondary')); 
                                                        ?>">
                                                            <?= ucfirst($request['urgency']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= date('M j, Y', strtotime($request['created_at'])) ?></td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-primary view-received-details"
                                                                    data-request='<?= json_encode($request) ?>'
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#receivedRequestModal">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <?php if ($request['status'] == 'pending'): ?>
                                                                <button type="button" 
                                                                        class="btn btn-sm btn-success approve-request"
                                                                        data-request-id="<?= $request['id'] ?>">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                                <button type="button" 
                                                                        class="btn btn-sm btn-danger reject-request"
                                                                        data-request-id="<?= $request['id'] ?>">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted">No Received Requests</h4>
                                    <p class="text-muted">You haven't received any blood requests yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- General Requests Tab -->
                <div class="tab-pane fade" id="general" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">General Blood Requests</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($requests)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>Patient Name</th>
                                                <th>Blood Type</th>
                                                <th>Units Required</th>
                                                <th>Urgency</th>
                                                <th>Location</th>
                                                <th>Status</th>
                                                <th>Date Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($requests as $request): ?>
                                                <tr>
                                                    <td><?= esc($request['patient_name']) ?></td>
                                                    <td><span class="blood-badge"><?= esc($request['blood_type']) ?></span></td>
                                                    <td><?= (int)$request['units_required'] ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= 
                                                            $request['urgency'] == 'critical' ? 'danger' : 
                                                                   ($request['urgency'] == 'high' ? 'warning' : 
                                                                   ($request['urgency'] == 'medium' ? 'info' : 'secondary')); 
                                                        ?>">
                                                            <?= ucfirst($request['urgency']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= esc($request['location']) ?></td>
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
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-primary view-details-btn"
                                                                data-patient="<?= esc($request['patient_name']) ?>"
                                                                data-blood="<?= esc($request['blood_type']) ?>"
                                                                data-units="<?= (int)$request['units_required'] ?>"
                                                                data-urgency="<?= ucfirst($request['urgency']) ?>"
                                                                data-status="<?= ucfirst($request['status']) ?>"
                                                                data-created="<?= date('M j, Y g:i A', strtotime($request['created_at'])) ?>"
                                                                data-hospital="<?= esc($request['hospital_name'] ?? '') ?>"
                                                                data-location="<?= esc($request['location']) ?>"
                                                                data-contact="<?= esc($request['contact_number'] ?? '') ?>"
                                                                data-description="<?= esc($request['description'] ?? '') ?>"
                                                                data-statusraw="<?= $request['status'] ?>"
                                                                data-id="<?= $request['id'] ?>"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#requestDetailsModal">
                                                            <i class="fas fa-eye"></i>
                                                        </button>

                                                        <?php if ($request['status'] == 'pending'): ?>
                                                            <a href="<?= base_url('blood_requests/edit/' . $request['id']) ?>" 
                                                               class="btn btn-sm btn-outline-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-hand-holding-medical fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted">No Blood Requests</h4>
                                    <p class="text-muted">You haven't made any blood requests yet.</p>
                                    <a href="<?= base_url('blood_requests') ?>" class="btn btn-blood">Make Your First Request</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sent Request Details Modal -->
<div class="modal fade" id="sentRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="sentRequestDetails">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>

<!-- Received Request Details Modal -->
<div class="modal fade" id="receivedRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="receivedRequestDetails">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <div id="receivedRequestActions">
                    <!-- Actions will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- General Request Details Modal -->
<div class="modal" id="requestDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="request-details-content"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="editRequestBtn" class="btn btn-blood d-none">Edit Request</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Handle sent request details
    document.querySelectorAll('.view-sent-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const request = JSON.parse(this.dataset.request);
            const content = document.getElementById('sentRequestDetails');
            
            content.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>To Donor:</strong><br>${request.donor_name}</p>
                        <p><strong>Patient Name:</strong><br>${request.patient_name}</p>
                        <p><strong>Blood Type:</strong><br><span class="blood-badge">${request.blood_type}</span></p>
                        <p><strong>Units Required:</strong><br>${request.units_required}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Urgency:</strong><br>${request.urgency}</p>
                        <p><strong>Status:</strong><br>${request.status}</p>
                        <p><strong>Date Sent:</strong><br>${new Date(request.created_at).toLocaleDateString()}</p>
                    </div>
                </div>
                ${request.hospital_name ? `<p><strong>Hospital:</strong><br>${request.hospital_name}</p>` : ''}
                ${request.location ? `<p><strong>Location:</strong><br>${request.location}</p>` : ''}
                ${request.contact_number ? `<p><strong>Contact:</strong><br>${request.contact_number}</p>` : ''}
                ${request.description ? `<p><strong>Additional Info:</strong><br>${request.description}</p>` : ''}
            `;
        });
    });

    // Handle received request details
    document.querySelectorAll('.view-received-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const request = JSON.parse(this.dataset.request);
            const content = document.getElementById('receivedRequestDetails');
            const actions = document.getElementById('receivedRequestActions');
            
            content.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>From:</strong><br>${request.requester_name}</p>
                        <p><strong>Patient Name:</strong><br>${request.patient_name}</p>
                        <p><strong>Blood Type:</strong><br><span class="blood-badge">${request.blood_type}</span></p>
                        <p><strong>Units Required:</strong><br>${request.units_required}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Urgency:</strong><br>${request.urgency}</p>
                        <p><strong>Status:</strong><br>${request.status}</p>
                        <p><strong>Date Received:</strong><br>${new Date(request.created_at).toLocaleDateString()}</p>
                    </div>
                </div>
                ${request.hospital_name ? `<p><strong>Hospital:</strong><br>${request.hospital_name}</p>` : ''}
                ${request.location ? `<p><strong>Location:</strong><br>${request.location}</p>` : ''}
                ${request.contact_number ? `<p><strong>Contact:</strong><br>${request.contact_number}</p>` : ''}
                ${request.description ? `<p><strong>Additional Info:</strong><br>${request.description}</p>` : ''}
            `;

            if (request.status === 'pending') {
                actions.innerHTML = `
                    <button type="button" class="btn btn-success approve-request-modal" data-request-id="${request.id}">
                        <i class="fas fa-check me-1"></i>Approve
                    </button>
                    <button type="button" class="btn btn-danger reject-request-modal" data-request-id="${request.id}">
                        <i class="fas fa-times me-1"></i>Reject
                    </button>
                `;
            } else {
                actions.innerHTML = '';
            }
        });
    });

    // Handle general request details
    const modal = document.getElementById('requestDetailsModal');
    const content = document.getElementById('request-details-content');
    const editBtn = document.getElementById('editRequestBtn');

    document.querySelectorAll('.view-details-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const statusRaw = btn.dataset.statusraw;

            // Fill modal dynamically
            content.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Patient Name:</strong><br>${btn.dataset.patient}</p>
                        <p><strong>Blood Type:</strong><br><span class="blood-badge">${btn.dataset.blood}</span></p>
                        <p><strong>Units Required:</strong><br>${btn.dataset.units}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Urgency:</strong><br>${btn.dataset.urgency}</p>
                        <p><strong>Status:</strong><br>${btn.dataset.status}</p>
                        <p><strong>Created:</strong><br>${btn.dataset.created}</p>
                    </div>
                </div>
                ${btn.dataset.hospital ? `<p><strong>Hospital:</strong><br>${btn.dataset.hospital}</p>` : ''}
                ${btn.dataset.location ? `<p><strong>Location:</strong><br>${btn.dataset.location}</p>` : ''}
                ${btn.dataset.contact ? `<p><strong>Contact:</strong><br>${btn.dataset.contact}</p>` : ''}
                ${btn.dataset.description ? `<p><strong>Description:</strong><br>${btn.dataset.description}</p>` : ''}
            `;

            // Show edit button only for pending
            if (statusRaw === 'pending') {
                editBtn.classList.remove('d-none');
                editBtn.href = `<?= base_url('blood_requests/edit/') ?>${btn.dataset.id}`;
            } else {
                editBtn.classList.add('d-none');
            }
        });
    });

    // Handle approve/reject actions
    function handleRequestAction(requestId, action) {
        fetch('<?= base_url('handle_blood_request/') ?>' + requestId + '/' + action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to update request');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // Table row actions
    document.querySelectorAll('.approve-request').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to approve this blood request?')) {
                handleRequestAction(this.dataset.requestId, 'approve');
            }
        });
    });

    document.querySelectorAll('.reject-request').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to reject this blood request?')) {
                handleRequestAction(this.dataset.requestId, 'reject');
            }
        });
    });

    // Modal actions
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('approve-request-modal')) {
            if (confirm('Are you sure you want to approve this blood request?')) {
                handleRequestAction(e.target.dataset.requestId, 'approve');
            }
        }
        
        if (e.target.classList.contains('reject-request-modal')) {
            if (confirm('Are you sure you want to reject this blood request?')) {
                handleRequestAction(e.target.dataset.requestId, 'reject');
            }
        }
    });
});
</script>

<?= $this->include('includes/footer') ?>