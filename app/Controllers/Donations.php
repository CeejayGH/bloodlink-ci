<?php

namespace App\Controllers;

class Donations extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        $data['donations'] = $this->donationModel->getDonationsWithRequest($userId);
        $data['blood_types'] = $this->getBloodTypes();
        
        return view('donations', $data);
    }

    public function record()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        
        $rules = [
            'blood_type' => 'required',
            'units_donated' => 'required',
            'donation_date' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $donationData = [
            'donor_id' => $userId,
            'blood_type' => $this->request->getPost('blood_type'),
            'units_donated' => $this->request->getPost('units_donated'),
            'donation_date' => $this->request->getPost('donation_date'),
            'health_screening' => $this->request->getPost('health_screening'),
            'notes' => $this->request->getPost('notes'),
            'status' => 'completed'
        ];
        
        if ($this->donationModel->save($donationData)) {
            // Update user's last donation date
            $this->userModel->update($userId, [
                'last_donation_date' => $donationData['donation_date']
            ]);
            
            return redirect()->to('/donations')->with('success', 'Donation recorded successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to record donation. Please try again.');
        }
    }
}