<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Requests extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $data['requests'] = $this->bloodRequestModel->getRequestsWithUser(null, true);
        
        // Get counts
        $data['pending_count'] = $this->bloodRequestModel->where('status', 'pending')->countAllResults();
        $data['critical_count'] = $this->bloodRequestModel->where('urgency', 'critical')->where('status', 'pending')->countAllResults();
        
        return view('admin/requests', $data);
    }

    public function approve($id)
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $this->bloodRequestModel->update($id, ['status' => 'approved']);
        return redirect()->back()->with('success', 'Blood request approved successfully!');
    }

    public function reject($id)
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $this->bloodRequestModel->update($id, ['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Blood request rejected!');
    }

    public function fulfill($id)
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $this->bloodRequestModel->update($id, ['status' => 'fulfilled']);
        return redirect()->back()->with('success', 'Blood request marked as fulfilled!');
    }
}