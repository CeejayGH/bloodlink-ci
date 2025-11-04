<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }
        
        $userId = $this->session->get('user_id');
        $isAdmin = $this->isAdmin();
        
        $data = [];
        
        if ($isAdmin) {
            // Admin stats
            $data['total_users'] = $this->userModel->where('role', 'user')->countAllResults();
            $data['total_requests'] = $this->bloodRequestModel->countAll();
            $data['pending_requests'] = $this->bloodRequestModel->where('status', 'pending')->countAllResults();
            $data['total_donations'] = $this->donationModel->countAll();
        } else {
            // User stats
            $data['user_requests'] = $this->bloodRequestModel->where('user_id', $userId)->countAllResults();
            $data['user_donations'] = $this->donationModel->where('donor_id', $userId)->countAllResults();
            $data['pending_user_requests'] = $this->bloodRequestModel->where('user_id', $userId)->where('status', 'pending')->countAllResults();
            
            // Available donors count
            $user = $this->userModel->find($userId);
            $data['available_donors'] = $this->userModel
                ->where('role', 'user')
                ->like('city', $user['city'])
                ->where('id !=', $userId)
                ->where("(last_donation_date IS NULL OR last_donation_date < DATE_SUB(CURDATE(), INTERVAL 3 MONTH))")
                ->countAllResults();
            $data['user_city'] = $user['city'];
        }
        
        // Recent requests
        if ($isAdmin) {
            $builder = $this->bloodRequestModel->db->table('blood_requests br');
            $builder->select('br.*, u.name as requester_name');
            $builder->join('users u', 'br.user_id = u.id');
            $builder->orderBy('br.created_at', 'DESC');
            $builder->limit(5);
            $data['recent_requests'] = $builder->get()->getResultArray();
        } else {
            $data['recent_requests'] = $this->bloodRequestModel
                ->where('user_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->findAll();
        }
        
        $data['is_admin'] = $isAdmin;
        
        return view('dashboard', $data);
    }
}