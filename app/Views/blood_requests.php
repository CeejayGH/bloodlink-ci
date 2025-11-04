<?php $page_title = $edit_mode ? "Edit Blood Request - BloodLink" : "New Blood Request - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <?= $edit_mode ? 'Edit Blood Request' : 'New Blood Request' ?>
                </h1>
                <a href="<?= base_url('requests') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Requests
                </a>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <div><?= $error ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Request Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('blood_requests/save') ?>">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="edit_mode" value="1">
                            <input type="hidden" name="request_id" value="<?= $edit_request['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="patient_name" class="form-label">Patient Name *</label>
                                    <input type="text" class="form-control" id="patient_name" name="patient_name" 
                                           value="<?= $edit_mode ? $edit_request['patient_name'] : old('patient_name') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="blood_type" class="form-label">Blood Type Required *</label>
                                    <select class="form-select" id="blood_type" name="blood_type" required>
                                        <option value="">Select Blood Type</option>
                                        <?php foreach ($blood_types as $type): ?>
                                            <option value="<?= $type ?>" 
                                                <?= ($edit_mode && $edit_request['blood_type'] == $type) || old('blood_type') == $type ? 'selected' : '' ?>>
                                                <?= $type ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="units_required" class="form-label">Units Required *</label>
                                    <select class="form-select" id="units_required" name="units_required" required>
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <option value="<?= $i ?>" 
                                                <?= ($edit_mode && $edit_request['units_required'] == $i) || old('units_required') == $i ? 'selected' : '' ?>>
                                                <?= $i ?> Unit<?= $i > 1 ? 's' : '' ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="urgency" class="form-label">Urgency Level *</label>
                                    <select class="form-select" id="urgency" name="urgency" required>
                                        <option value="low" <?= ($edit_mode && $edit_request['urgency'] == 'low') || old('urgency') == 'low' ? 'selected' : '' ?>>Low</option>
                                        <option value="medium" <?= ($edit_mode && $edit_request['urgency'] == 'medium') || old('urgency') == 'medium' ? 'selected' : '' ?>>Medium</option>
                                        <option value="high" <?= ($edit_mode && $edit_request['urgency'] == 'high') || old('urgency') == 'high' ? 'selected' : '' ?>>High</option>
                                        <option value="critical" <?= ($edit_mode && $edit_request['urgency'] == 'critical') || old('urgency') == 'critical' ? 'selected' : '' ?>>Critical</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="contact_number" class="form-label">Contact Number *</label>
                                    <input type="tel" class="form-control" id="contact_number" name="contact_number" 
                                           value="<?= $edit_mode ? $edit_request['contact_number'] : old('contact_number') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hospital_name" class="form-label">Hospital/Clinic Name</label>
                                    <input type="text" class="form-control" id="hospital_name" name="hospital_name" 
                                           value="<?= $edit_mode ? $edit_request['hospital_name'] : old('hospital_name') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="location" class="form-label">Location *</label>
                                    <input type="text" class="form-control" id="location" name="location" 
                                           value="<?= $edit_mode ? $edit_request['location'] : old('location') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Additional Information</label>
                            <textarea class="form-control" id="description" name="description" rows="4" 
                                      placeholder="Please provide any additional details about the patient's condition, specific requirements, or other relevant information"><?= $edit_mode ? $edit_request['description'] : old('description') ?></textarea>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Important Information</h6>
                            <ul class="mb-0">
                                <li>All blood requests are reviewed by our admin team for verification</li>
                                <li>Critical requests are prioritized and processed immediately</li>
                                <li>Please ensure all contact information is accurate</li>
                                <li>You will be notified once your request is approved</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('requests') ?>" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-blood">
                                <?= $edit_mode ? 'Update Request' : 'Submit Request' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('includes/footer') ?>