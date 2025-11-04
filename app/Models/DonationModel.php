<?php

namespace App\Models;

use CodeIgniter\Model;

class DonationModel extends Model
{
    protected $table = 'donations';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'donor_id', 'request_id', 'blood_type', 'units_donated',
        'donation_date', 'health_screening', 'status', 'notes'
    ];
    protected $useTimestamps = true;

    public function getDonationsWithRequest($donorId = null)
    {
        $builder = $this->db->table('donations d');
        $builder->select('d.*, br.patient_name');
        $builder->join('blood_requests br', 'd.request_id = br.id', 'left');
        
        if ($donorId) {
            $builder->where('d.donor_id', $donorId);
        }
        
        $builder->orderBy('d.donation_date', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}