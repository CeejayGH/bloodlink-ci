<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Users extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $builder = $this->userModel->db->table('users u');
        $builder->select('u.*, 
            (SELECT COUNT(*) FROM blood_requests WHERE user_id = u.id) as request_count,
            (SELECT COUNT(*) FROM donations WHERE donor_id = u.id) as donation_count');
        $builder->orderBy('u.created_at', 'DESC');
        
        $data['users'] = $builder->get()->getResultArray();
        
        return view('admin/users', $data);
    }

    public function activate($id)
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $this->userModel->update($id, ['status' => 'active']);
        return redirect()->back()->with('success', 'User activated successfully!');
    }

    public function deactivate($id)
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $this->userModel->update($id, ['status' => 'inactive']);
        return redirect()->back()->with('success', 'User deactivated successfully!');
    }

    public function delete($id)
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        $user = $this->userModel->find($id);
        if ($user && $user['role'] != 'admin') {
            $this->userModel->delete($id);
            return redirect()->back()->with('success', 'User deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Cannot delete admin users!');
        }
    }
}