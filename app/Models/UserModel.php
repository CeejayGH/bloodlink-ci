<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'email', 'password', 'blood_type', 'phone', 'address', 
        'city', 'is_donor', 'last_donation_date', 'health_info', 
        'role', 'status', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getBloodTypes()
    {
        return ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    }

    public function authenticate($email, $password)
    {
        $user = $this->where('email', $email)
                    ->where('status', 'active')
                    ->first();

        if ($user) {
            // Check hashed password
            if (password_verify($password, $user['password'])) {
                return $user;
            }
            // For testing: check plain text password
            elseif ($user['password'] === $password) {
                return $user;
            }
        }

        return false;
    }
}