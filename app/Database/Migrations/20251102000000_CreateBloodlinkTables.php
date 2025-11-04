<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBloodLinkTables extends Migration
{
    public function up()
    {
        // Users table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'blood_type' => [
                'type' => 'ENUM',
                'constraint' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                'null' => true,
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
                'null' => true,
            ],
            'address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'city' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'is_donor' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'last_donation_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'health_info' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['user', 'admin'],
                'default' => 'user',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // Blood requests table
        $this->forge->addField([
    'id' => [
        'type' => 'INT',
        'constraint' => 11,
        'unsigned' => true,
        'auto_increment' => true,
    ],
    'user_id' => [
        'type' => 'INT',
        'constraint' => 11,
        'unsigned' => true,
        'null' => true, // Make nullable for direct donor requests
    ],
    'requester_id' => [
        'type' => 'INT',
        'constraint' => 11,
        'unsigned' => true,
        'null' => true, // For direct donor requests
    ],
    'donor_id' => [
        'type' => 'INT',
        'constraint' => 11,
        'unsigned' => true,
        'null' => true, // For direct donor requests
    ],
    'patient_name' => [
        'type' => 'VARCHAR',
        'constraint' => '100',
    ],
    'blood_type' => [
        'type' => 'ENUM',
        'constraint' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
    ],
    'units_required' => [
        'type' => 'INT',
        'constraint' => 11,
    ],
    'hospital_name' => [
        'type' => 'VARCHAR',
        'constraint' => '255',
        'null' => true,
    ],
    'urgency' => [
        'type' => 'ENUM',
        'constraint' => ['low', 'medium', 'high', 'critical'],
        'default' => 'medium',
    ],
    'description' => [
        'type' => 'TEXT',
        'null' => true,
    ],
    'location' => [
        'type' => 'VARCHAR',
        'constraint' => '255',
    ],
    'contact_number' => [
        'type' => 'VARCHAR',
        'constraint' => '20',
        'null' => true,
    ],
    'status' => [
        'type' => 'ENUM',
        'constraint' => ['pending', 'approved', 'fulfilled', 'cancelled', 'rejected'],
        'default' => 'pending',
    ],
    'request_type' => [
        'type' => 'ENUM',
        'constraint' => ['general', 'direct'],
        'default' => 'general',
    ],
    'responded_at' => [
        'type' => 'TIMESTAMP',
        'null' => true,
    ],
    'created_at' => [
        'type' => 'TIMESTAMP',
        'default' => 'CURRENT_TIMESTAMP',
    ],
    'updated_at' => [
        'type' => 'TIMESTAMP',
        'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
    ],
]);
$this->forge->addKey('id', true);
$this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
$this->forge->addForeignKey('requester_id', 'users', 'id', 'CASCADE', 'CASCADE');
$this->forge->addForeignKey('donor_id', 'users', 'id', 'CASCADE', 'CASCADE');
$this->forge->createTable('blood_requests');

        // Donations table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'donor_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'request_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'blood_type' => [
                'type' => 'ENUM',
                'constraint' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            ],
            'units_donated' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 1,
            ],
            'donation_date' => [
                'type' => 'DATE',
            ],
            'health_screening' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['scheduled', 'completed', 'cancelled'],
                'default' => 'scheduled',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('donor_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('request_id', 'blood_requests', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('donations');

        // Insert admin user (password: admin123)
        $this->db->table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@bloodlink.com',
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'role' => 'admin'
        ]);

        // Insert sample users
        $this->db->table('users')->insertBatch([
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                'blood_type' => 'O+',
                'phone' => '1234567890',
                'city' => 'New York',
                'is_donor' => 1
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                'blood_type' => 'A-',
                'phone' => '1234567891',
                'city' => 'Los Angeles',
                'is_donor' => 1
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('donations');
        $this->forge->dropTable('blood_requests');
        $this->forge->dropTable('users');
    }
}