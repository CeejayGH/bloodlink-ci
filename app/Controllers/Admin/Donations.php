<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Donations extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }
        
        // Get statistics
        $data['total_donations'] = $this->donationModel->countAll();
        $data['completed_donations'] = $this->donationModel->where('status', 'completed')->countAllResults();
        $data['total_units'] = $this->donationModel->selectSum('units_donated')->where('status', 'completed')->get()->getRow()->units_donated ?? 0;
        
        // Blood type statistics
        $builder = $this->donationModel->db->table('donations');
        $builder->select('blood_type, COUNT(*) as count, SUM(units_donated) as units');
        $builder->where('status', 'completed');
        $builder->groupBy('blood_type');
        $builder->orderBy('count', 'DESC');
        $data['blood_type_stats'] = $builder->get()->getResultArray();
        
        // Recent donations
        $builder = $this->donationModel->db->table('donations d');
        $builder->select('d.*, u.name as donor_name');
        $builder->join('users u', 'd.donor_id = u.id');
        $builder->orderBy('d.donation_date', 'DESC');
        $builder->limit(10);
        $data['recent_donations'] = $builder->get()->getResultArray();
        
        // Monthly statistics
        $builder = $this->donationModel->db->table('donations');
        $builder->select("DATE_FORMAT(donation_date, '%Y-%m') as month, COUNT(*) as donation_count, SUM(units_donated) as units");
        $builder->where('status', 'completed');
        $builder->where("donation_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)");
        $builder->groupBy("DATE_FORMAT(donation_date, '%Y-%m')");
        $builder->orderBy('month');
        $data['monthly_stats'] = $builder->get()->getResultArray();
        
        return view('admin/donations', $data);
    }
}