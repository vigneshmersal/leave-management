<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        
        $employees = [
            ['name' => 'Arjun Sharma',    'email' => 'arjun@company.com',    'phone' => '+91 9876543210', 'department' => 'Engineering'],
            ['name' => 'Priya Mehta',     'email' => 'priya@company.com',    'phone' => '+91 9876543211', 'department' => 'Design'],
            ['name' => 'Ravi Kumar',      'email' => 'ravi@company.com',     'phone' => '+91 9876543212', 'department' => 'HR'],
            ['name' => 'Sneha Nair',      'email' => 'sneha@company.com',    'phone' => '+91 9876543213', 'department' => 'Marketing'],
            ['name' => 'Vikram Patel',    'email' => 'vikram@company.com',   'phone' => '+91 9876543214', 'department' => 'Finance'],
            ['name' => 'Ananya Singh',    'email' => 'ananya@company.com',   'phone' => '+91 9876543215', 'department' => 'Engineering'],
            ['name' => 'Karthik Reddy',   'email' => 'karthik@company.com',  'phone' => '+91 9876543216', 'department' => 'Operations'],
            ['name' => 'Divya Krishnan',  'email' => 'divya@company.com',    'phone' => '+91 9876543217', 'department' => 'Product'],
        ];

        foreach ($employees as $data) {
            Employee::create($data);
        }

        $leaves = [
            ['employee_id' => 1, 'from_date' => '2025-05-10', 'to_date' => '2025-05-12', 'reason' => 'Family function — attending sibling wedding in hometown.', 'status' => 'approved', 'admin_remarks' => 'Approved. Enjoy the wedding!'],
            ['employee_id' => 2, 'from_date' => '2025-05-15', 'to_date' => '2025-05-15', 'reason' => 'Medical appointment scheduled for dental checkup.', 'status' => 'pending',  'admin_remarks' => null],
            ['employee_id' => 3, 'from_date' => '2025-05-20', 'to_date' => '2025-05-22', 'reason' => 'Annual leave for personal travel with family.', 'status' => 'rejected', 'admin_remarks' => 'Critical HR audit scheduled this week.'],
            ['employee_id' => 4, 'from_date' => '2025-05-25', 'to_date' => '2025-05-26', 'reason' => 'Not feeling well — fever and throat infection.', 'status' => 'pending',  'admin_remarks' => null],
            ['employee_id' => 1, 'from_date' => '2025-06-02', 'to_date' => '2025-06-04', 'reason' => 'Personal work — need to handle property-related documentation.', 'status' => 'pending',  'admin_remarks' => null],
            ['employee_id' => 5, 'from_date' => '2025-06-10', 'to_date' => '2025-06-10', 'reason' => 'Medical emergency — parent hospitalised.', 'status' => 'approved', 'admin_remarks' => 'Hope your parent recovers soon.'],
        ];

        foreach ($leaves as $data) {
            LeaveRequest::create($data);
        }
    }
}
