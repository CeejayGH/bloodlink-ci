<?php

namespace App\Controllers;

use App\Models\BloodRequestModel;

class SearchDonors extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        $bloodType = $this->request->getGet('blood_type');
        $city = $this->request->getGet('city');
        $availability = $this->request->getGet('availability');
        
        $builder = $this->userModel
            ->where('is_donor', 1)
            ->where('status', 'active')
            ->where('id !=', $userId); // Exclude current user
        
        if (!empty($bloodType)) {
            $builder->where('blood_type', $bloodType);
        }
        
        if (!empty($city)) {
            $builder->like('city', $city);
        }
        
        if (!empty($availability) && $availability == 'available') {
            $builder->where("(last_donation_date IS NULL OR last_donation_date < DATE_SUB(CURDATE(), INTERVAL 3 MONTH))");
        }
        
        $data['donors'] = $builder->orderBy('city')->orderBy('name')->findAll();
        $data['blood_types'] = $this->getBloodTypes();
        $data['search_params'] = [
            'blood_type' => $bloodType,
            'city' => $city,
            'availability' => $availability
        ];
        
        return view('search_donors', $data);
    }

    public function getDonor($id)
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setJSON(['error' => 'Not authorized']);
        }
        
        $userId = $this->session->get('user_id');
        
        // Ensure user cannot view their own details through this endpoint
        if ($id == $userId) {
            return $this->response->setJSON(['error' => 'Cannot view your own donor details']);
        }
        
        $donor = $this->userModel->where('id', $id)->where('is_donor', 1)->first();
        
        if (!$donor) {
            return $this->response->setJSON(['error' => 'Donor not found']);
        }
        
        $lastDonation = $donor['last_donation_date'] ? 
            date('M j, Y', strtotime($donor['last_donation_date'])) : 'Never';
        $is_available = !$donor['last_donation_date'] || 
            strtotime($donor['last_donation_date']) < strtotime('-3 months');
        
        $html = '
        <div class="text-center mb-4">
            <i class="fas fa-user-circle fa-3x text-primary mb-3"></i>
            <h4>' . $donor['name'] . '</h4>
            <span class="blood-badge fs-5">' . $donor['blood_type'] . '</span>
        </div>

        <div class="row">
            <div class="col-6">
                <p><strong><i class="fas fa-city me-2"></i>City:</strong><br>' . $donor['city'] . '</p>
            </div>
            <div class="col-6">
                <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong><br>' . ($donor['phone'] ?: 'Not provided') . '</p>
            </div>
        </div>';

        if ($donor['address']) {
            $html .= '<p><strong><i class="fas fa-map-marker-alt me-2"></i>Address:</strong><br>' . $donor['address'] . '</p>';
        }

        $html .= '
        <p><strong><i class="fas fa-calendar me-2"></i>Last Donation:</strong><br>' . $lastDonation . '</p>
        <p><strong><i class="fas fa-info-circle me-2"></i>Status:</strong><br>
            <span class="badge bg-' . ($is_available ? 'success' : 'warning') . '">
                ' . ($is_available ? 'Available to donate' : 'Recently donated') . '
            </span>
        </p>';

        $html .= '
        <div class="alert alert-info mt-3">
            <h6><i class="fas fa-info-circle me-2"></i>Contact Information</h6>
            <p class="mb-0">Please contact the donor directly using the provided phone number to coordinate blood donation.</p>
        </div>';

        if ($donor['phone']) {
            $html .= '<div class="text-end">
                <a href="tel:' . $donor['phone'] . '" class="btn btn-blood">
                    <i class="fas fa-phone me-1"></i>Call Donor
                </a>
            </div>';
        }
        
        return $this->response->setJSON(['html' => $html]);
    }

    // New method to send direct request to donor
    public function send_blood_request()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please login to send blood requests.'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'donor_id' => 'required|is_natural_no_zero',
            'patient_name' => 'required|min_length[2]|max_length[100]',
            'blood_type' => 'required|in_list[A+,A-,B+,B-,AB+,AB-,O+,O-]',
            'units_required' => 'required|is_natural_no_zero|greater_than[0]|less_than_equal_to[10]',
            'urgency' => 'required|in_list[critical,high,medium,low]',
            'location' => 'required|min_length[2]|max_length[200]',
            'contact_number' => 'required|min_length[5]|max_length[20]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please fill all required fields correctly.'
            ]);
        }

        $requestModel = new BloodRequestModel();
        $requesterId = $this->session->get('user_id');
        $donorId = $this->request->getPost('donor_id');

        // Check if donor exists
        $donor = $this->userModel->find($donorId);
        if (!$donor) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Donor not found.'
            ]);
        }

        // Prevent sending request to yourself
        if ($requesterId == $donorId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You cannot send a blood request to yourself.'
            ]);
        }

        // Check for recent duplicate requests (prevent spam)
        if ($requestModel->hasRecentRequest($requesterId, $donorId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You have already sent a request to this donor recently. Please wait 24 hours before sending another request.'
            ]);
        }
        
        try {
            $data = [
                'requester_id' => $requesterId,
                'donor_id' => $donorId,
                'patient_name' => $this->request->getPost('patient_name'),
                'blood_type' => $this->request->getPost('blood_type'),
                'units_required' => $this->request->getPost('units_required'),
                'urgency' => $this->request->getPost('urgency'),
                'hospital_name' => $this->request->getPost('hospital_name'),
                'location' => $this->request->getPost('location'),
                'contact_number' => $this->request->getPost('contact_number'),
                'description' => $this->request->getPost('description'),
                'status' => 'pending',
                'request_type' => 'direct',
                'created_at' => date('Y-m-d H:i:s')
            ];

            $requestModel->insert($data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Blood request sent successfully! The donor will be notified.'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Blood request sending failed: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to send request. Please try again.'
            ]);
        }
    }

    // Handle approve/reject actions
    public function handle_blood_request($requestId, $action)
    {
        if (!in_array($action, ['approve', 'reject'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid action'
            ]);
        }

        if (!$this->isLoggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please login to manage requests.'
            ]);
        }

        $requestModel = new BloodRequestModel();
        $userId = $this->session->get('user_id');

        // Verify the request belongs to the current user as donor
        $request = $requestModel->where('id', $requestId)
                              ->where('donor_id', $userId)
                              ->first();

        if (!$request) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Request not found or you are not authorized to manage this request.'
            ]);
        }

        // Check if request is already processed
        if ($request['status'] != 'pending') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This request has already been processed.'
            ]);
        }

        try {
            $status = $action === 'approve' ? 'approved' : 'rejected';
            $requestModel->update($requestId, [
                'status' => $status,
                'responded_at' => date('Y-m-d H:i:s')
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Request ' . $status . ' successfully!'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Blood request update failed: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update request. Please try again.'
            ]);
        }
    }
}