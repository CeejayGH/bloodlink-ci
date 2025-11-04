<?php

namespace App\Controllers;

use App\Models\BloodRequestModel;

class BloodRequests extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $data['blood_types'] = $this->getBloodTypes();
        $data['edit_mode'] = false;
        
        // Check if editing
        $requestId = $this->request->getGet('edit');
        if ($requestId) {
            $userId = $this->session->get('user_id');
            $request = $this->bloodRequestModel->where('id', $requestId)->where('user_id', $userId)->first();
            
            if ($request) {
                $data['edit_mode'] = true;
                $data['edit_request'] = $request;
            } else {
                return redirect()->to('/requests');
            }
        }
        
        return view('blood_requests', $data);
    }

    public function list()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        $requestModel = new BloodRequestModel();
        
        $data['requests'] = $requestModel->getGeneralRequests($userId);
        $data['sent_requests'] = $requestModel->getSentRequests($userId);
        $data['received_requests'] = $requestModel->getReceivedRequests($userId);
        $data['received_requests_count'] = $requestModel->getPendingRequestsCount($userId);
        
        return view('requests', $data);
    }

    public function save()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        $editMode = $this->request->getPost('edit_mode');
        
        $rules = [
            'patient_name' => 'required',
            'blood_type' => 'required',
            'units_required' => 'required',
            'urgency' => 'required',
            'contact_number' => 'required',
            'location' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $requestData = [
            'patient_name' => $this->request->getPost('patient_name'),
            'blood_type' => $this->request->getPost('blood_type'),
            'units_required' => $this->request->getPost('units_required'),
            'hospital_name' => $this->request->getPost('hospital_name'),
            'urgency' => $this->request->getPost('urgency'),
            'description' => $this->request->getPost('description'),
            'location' => $this->request->getPost('location'),
            'contact_number' => $this->request->getPost('contact_number'),
            'request_type' => 'general'
        ];
        
        if ($editMode) {
            $requestId = $this->request->getPost('request_id');
            $this->bloodRequestModel->update($requestId, $requestData);
            $message = "Blood request updated successfully!";
        } else {
            $requestData['user_id'] = $userId;
            $this->bloodRequestModel->insert($requestData);
            $message = "Blood request submitted successfully! It will be reviewed by our team.";
        }
        
        return redirect()->to('/requests')->with('success', $message);
    }

    public function edit($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        $request = $this->bloodRequestModel->where('id', $id)->where('user_id', $userId)->first();
        
        if (!$request) {
            return redirect()->to('/requests');
        }
        
        $data['blood_types'] = $this->getBloodTypes();
        $data['edit_mode'] = true;
        $data['edit_request'] = $request;
        
        return view('blood_requests', $data);
    }
}