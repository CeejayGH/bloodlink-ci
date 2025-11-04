<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn() || $this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $userId = $this->session->get('user_id');
        $data['user'] = $this->userModel->find($userId);
        $data['blood_types'] = $this->getBloodTypes();
        
        // Get user stats
        $data['donation_stats'] = $this->donationModel
            ->select('COUNT(*) as total_donations, MAX(donation_date) as last_donation')
            ->where('donor_id', $userId)
            ->where('status', 'completed')
            ->get()->getRowArray();
            
        $data['request_stats'] = $this->bloodRequestModel
            ->select('COUNT(*) as total_requests, COUNT(CASE WHEN status = "approved" THEN 1 END) as approved_requests')
            ->where('user_id', $userId)
            ->get()->getRowArray();
        
        return view('profile', $data);
    }

    public function update()
    {
        if (!$this->isLoggedIn() || $this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $userId = $this->session->get('user_id');
        
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'blood_type' => 'required',
            'phone' => 'required',
            'city' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $userData = [
            'id' => $userId,
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'blood_type' => $this->request->getPost('blood_type'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'city' => $this->request->getPost('city'),
            'health_info' => $this->request->getPost('health_info')
        ];
        
        if ($this->userModel->save($userData)) {
            $this->session->set('user_name', $userData['name']);
            return redirect()->to('/profile')->with('success', 'Profile updated successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update profile. Please try again.');
        }
    }
}