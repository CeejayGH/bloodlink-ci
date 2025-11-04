<?php $page_title = "Search Donors - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Search Blood Donors</h1>
                <a href="<?= base_url('blood_requests') ?>" class="btn btn-blood">
                    <i class="fas fa-hand-holding-medical me-1"></i>Request Blood
                </a>
            </div>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Search Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="blood_type" class="form-label">Blood Type</label>
                        <select class="form-select" id="blood_type" name="blood_type">
                            <option value="">Any Blood Type</option>
                            <?php foreach ($blood_types as $type): ?>
                                <option value="<?= $type ?>" 
                                    <?= $search_params['blood_type'] == $type ? 'selected' : '' ?>>
                                    <?= $type ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" id="city" name="city" 
                               value="<?= $search_params['city'] ?>" placeholder="Enter city">
                    </div>
                    
                    <div class="col-md-3">
                        <label for="availability" class="form-label">Availability</label>
                        <select class="form-select" id="availability" name="availability">
                            <option value="">All Donors</option>
                            <option value="available" <?= $search_params['availability'] == 'available' ? 'selected' : '' ?>>
                                Available to Donate
                            </option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-blood">
                                <i class="fas fa-search me-1"></i>Search
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Information Alert -->
    <div class="alert alert-info mb-4">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Note:</strong> Your own profile is automatically excluded from search results. You will only see other available donors.
    </div>

    <!-- Donors List -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Available Donors</h5>
            <span class="badge bg-primary"><?= count($donors) ?> donors found</span>
        </div>
        <div class="card-body">
            <?php if (!empty($donors)): ?>
                <div class="row">
                    <?php foreach ($donors as $donor): 
                        $last_donation = $donor['last_donation_date'] ? 
                            date('M j, Y', strtotime($donor['last_donation_date'])) : 'Never';
                        $is_available = !$donor['last_donation_date'] || 
                            strtotime($donor['last_donation_date']) < strtotime('-3 months');
                    ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 donor-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title"><?= $donor['name'] ?></h5>
                                        <span class="blood-badge"><?= $donor['blood_type'] ?></span>
                                    </div>
                                    
                                    <div class="donor-info mb-3">
                                        <p class="mb-2">
                                            <i class="fas fa-city me-2 text-muted"></i>
                                            <?= $donor['city'] ?>
                                        </p>
                                        <?php if ($donor['phone']): ?>
                                            <p class="mb-2">
                                                <i class="fas fa-phone me-2 text-muted"></i>
                                                <?= $donor['phone'] ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="mb-0">
                                            <i class="fas fa-calendar me-2 text-muted"></i>
                                            Last donation: <?= $last_donation ?>
                                        </p>
                                    </div>
                                    
                                    <div class="donor-status">
                                        <?php if ($is_available): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Available to donate
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i>Recently donated
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm view-donor" 
                                                data-id="<?= $donor['id'] ?>"
                                                data-bs-toggle="modal" data-bs-target="#donorModal">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </button>
                                        <?php if ($is_available): ?>
                                            <button type="button" class="btn btn-blood btn-sm send-request" 
                                                    data-donor-id="<?= $donor['id'] ?>"
                                                    data-donor-name="<?= $donor['name'] ?>"
                                                    data-bs-toggle="modal" data-bs-target="#sendRequestModal">
                                                <i class="fas fa-paper-plane me-1"></i>Send Request
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No Donors Found</h4>
                    <p class="text-muted">No donors match your search criteria. Try adjusting your filters.</p>
                    <a href="<?= base_url('search_donors') ?>" class="btn btn-blood">Clear Filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Donor Details Modal -->
<div class="modal fade" id="donorModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Donor Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="donorDetails">
        <div class="text-center text-muted py-4">
          <div class="spinner-border text-primary mb-3"></div>
          <p>Loading details...</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Send Request Modal -->
<div class="modal fade" id="sendRequestModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Send Blood Request</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="sendRequestForm" method="POST">
        <div class="modal-body">
          <input type="hidden" name="donor_id" id="donor_id">
          <div class="mb-3">
            <label class="form-label">To Donor:</label>
            <p class="form-control-plaintext fw-bold" id="donor_name_display"></p>
          </div>
          <div class="mb-3">
            <label for="patient_name" class="form-label">Patient Name *</label>
            <input type="text" class="form-control" id="patient_name" name="patient_name" required>
          </div>
          <div class="mb-3">
            <label for="blood_type" class="form-label">Blood Type Needed *</label>
            <select class="form-select" id="blood_type" name="blood_type" required>
              <option value="">Select Blood Type</option>
              <?php foreach ($blood_types as $type): ?>
                <option value="<?= $type ?>"><?= $type ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="units_required" class="form-label">Units Required *</label>
            <input type="number" class="form-control" id="units_required" name="units_required" min="1" max="10" required>
          </div>
          <div class="mb-3">
            <label for="urgency" class="form-label">Urgency *</label>
            <select class="form-select" id="urgency" name="urgency" required>
              <option value="">Select Urgency</option>
              <option value="critical">Critical (Within 24 hours)</option>
              <option value="high">High (Within 2-3 days)</option>
              <option value="medium">Medium (Within a week)</option>
              <option value="low">Low (When convenient)</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="hospital_name" class="form-label">Hospital Name</label>
            <input type="text" class="form-control" id="hospital_name" name="hospital_name">
          </div>
          <div class="mb-3">
            <label for="location" class="form-label">Location *</label>
            <input type="text" class="form-control" id="location" name="location" required>
          </div>
          <div class="mb-3">
            <label for="contact_number" class="form-label">Contact Number *</label>
            <input type="tel" class="form-control" id="contact_number" name="contact_number" required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Additional Information</label>
            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Any additional details about the patient or situation..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-blood">
            <i class="fas fa-paper-plane me-1"></i>Send Request
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.donor-card {
    transition: transform 0.2s;
}
.donor-card:hover {
    transform: translateY(-5px);
}
.donor-info p {
    margin-bottom: 0.5rem;
}
.blood-badge {
    background: #dc3545;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-weight: bold;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Load donor details
    const donorDetails = document.getElementById('donorDetails');
    document.querySelectorAll('.view-donor').forEach(button => {
        button.addEventListener('click', function() {
            const donorId = this.dataset.id;
            donorDetails.innerHTML = `
                <div class="text-center text-muted py-4">
                    <div class="spinner-border text-primary mb-3"></div>
                    <p>Loading details...</p>
                </div>
            `;

            fetch('<?= base_url('get_donor/') ?>' + donorId)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        donorDetails.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                    } else {
                        donorDetails.innerHTML = data.html;
                    }
                })
                .catch(() => {
                    donorDetails.innerHTML = `<div class="alert alert-danger">Failed to load donor details.</div>`;
                });
        });
    });

    // Handle send request modal
    document.querySelectorAll('.send-request').forEach(button => {
        button.addEventListener('click', function() {
            const donorId = this.dataset.donorId;
            const donorName = this.dataset.donorName;
            
            document.getElementById('donor_id').value = donorId;
            document.getElementById('donor_name_display').textContent = donorName;
            
            // Reset form
            document.getElementById('sendRequestForm').reset();
        });
    });

    // Handle send request form submission
    document.getElementById('sendRequestForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sending...';
        submitBtn.disabled = true;

        fetch('<?= base_url('send_blood_request') ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                const modal = bootstrap.Modal.getInstance(document.getElementById('sendRequestModal'));
                modal.hide();
                
                // Show success alert
                showAlert('Request sent successfully!', 'success');
            } else {
                showAlert(data.message || 'Failed to send request', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while sending the request', 'danger');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid').firstChild);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 5000);
    }
});
</script>

<?= $this->include('includes/footer') ?>