<?php

namespace App\Models;

use CodeIgniter\Model;

class BloodRequestModel extends Model
{
    protected $table = 'blood_requests';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'requester_id', 'donor_id', 'patient_name', 'blood_type', 'units_required',
        'hospital_name', 'urgency', 'description', 'location',
        'contact_number', 'status', 'request_type', 'responded_at'
    ];
    protected $useTimestamps = true;

    public function getRequestsWithUser($userId = null, $isAdmin = false)
    {
        $builder = $this->db->table('blood_requests br');
        $builder->select('br.*, u.name as requester_name, u.email, u.phone');
        $builder->join('users u', 'br.user_id = u.id');
        
        if (!$isAdmin && $userId) {
            $builder->where('br.user_id', $userId);
        }
        
        $builder->orderBy("
            CASE 
                WHEN br.urgency = 'critical' THEN 1
                WHEN br.urgency = 'high' THEN 2
                WHEN br.urgency = 'medium' THEN 3
                ELSE 4
            END,
            br.created_at DESC
        ");
        
        return $builder->get()->getResultArray();
    }

    // Get requests sent by user to specific donors
    public function getSentRequests($userId)
    {
        return $this->select('blood_requests.*, users.name as donor_name, users.phone as donor_phone, users.city as donor_city')
                   ->join('users', 'users.id = blood_requests.donor_id')
                   ->where('blood_requests.requester_id', $userId)
                   ->where('blood_requests.request_type', 'direct')
                   ->orderBy('blood_requests.created_at', 'DESC')
                   ->findAll();
    }

    // Get requests received by user from other users
    public function getReceivedRequests($userId)
    {
        return $this->select('blood_requests.*, requester.name as requester_name, requester.phone as requester_phone, requester.email as requester_email')
                   ->join('users as requester', 'requester.id = blood_requests.requester_id')
                   ->where('blood_requests.donor_id', $userId)
                   ->where('blood_requests.request_type', 'direct')
                   ->orderBy('blood_requests.created_at', 'DESC')
                   ->findAll();
    }

    // Get count of pending requests for notification
    public function getPendingRequestsCount($userId)
    {
        return $this->where('donor_id', $userId)
                   ->where('status', 'pending')
                   ->where('request_type', 'direct')
                   ->countAllResults();
    }

    // Check if user has already sent a request to this donor recently (prevent spam)
    public function hasRecentRequest($requesterId, $donorId, $hours = 24)
    {
        return $this->where('requester_id', $requesterId)
                   ->where('donor_id', $donorId)
                   ->where('request_type', 'direct')
                   ->where('created_at >=', date('Y-m-d H:i:s', strtotime("-$hours hours")))
                   ->countAllResults() > 0;
    }

    // Get general requests (for admin/global view)
    public function getGeneralRequests($userId = null)
    {
        $builder = $this->where('request_type', 'general');
        
        if ($userId) {
            $builder->where('user_id', $userId);
        }
        
        return $builder->orderBy('created_at', 'DESC')->findAll();
    }
}