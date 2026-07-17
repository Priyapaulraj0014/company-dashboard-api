<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['first_name' => 'Sarah', 'last_name' => 'Chen', 'email' => 'sarah.chen@company.com', 'department' => 'Engineering', 'position' => 'Senior Engineer', 'phone' => '+1-555-0101', 'location' => 'New York', 'status' => 'active', 'salary' => 95000],
            ['first_name' => 'Marcus', 'last_name' => 'Lee', 'email' => 'marcus.lee@company.com', 'department' => 'Design', 'position' => 'Lead Designer', 'phone' => '+1-555-0102', 'location' => 'San Francisco', 'status' => 'active', 'salary' => 88000],
            ['first_name' => 'Priya', 'last_name' => 'Rao', 'email' => 'priya.rao@company.com', 'department' => 'Product', 'position' => 'Product Manager', 'phone' => '+1-555-0103', 'location' => 'Austin', 'status' => 'on_leave', 'salary' => 102000],
            ['first_name' => 'Tom', 'last_name' => 'Kim', 'email' => 'tom.kim@company.com', 'department' => 'Engineering', 'position' => 'DevOps Engineer', 'phone' => '+1-555-0104', 'location' => 'Seattle', 'status' => 'active', 'salary' => 91000],
            ['first_name' => 'Alice', 'last_name' => 'Brown', 'email' => 'alice.brown@company.com', 'department' => 'Marketing', 'position' => 'Marketing Lead', 'phone' => '+1-555-0105', 'location' => 'Chicago', 'status' => 'active', 'salary' => 78000],
            ['first_name' => 'Ryan', 'last_name' => 'Nakamura', 'email' => 'ryan.n@company.com', 'department' => 'Analytics', 'position' => 'Data Analyst', 'phone' => '+1-555-0106', 'location' => 'Boston', 'status' => 'inactive', 'salary' => 82000],
            ['first_name' => 'Emma', 'last_name' => 'Wilson', 'email' => 'emma.w@company.com', 'department' => 'HR', 'position' => 'HR Manager', 'phone' => '+1-555-0107', 'location' => 'New York', 'status' => 'active', 'salary' => 85000],
            ['first_name' => 'James', 'last_name' => 'Taylor', 'email' => 'james.t@company.com', 'department' => 'Finance', 'position' => 'Financial Analyst', 'phone' => '+1-555-0108', 'location' => 'Dallas', 'status' => 'active', 'salary' => 89000],
            ['first_name' => 'Sofia', 'last_name' => 'Martinez', 'email' => 'sofia.m@company.com', 'department' => 'Engineering', 'position' => 'Frontend Developer', 'phone' => '+1-555-0109', 'location' => 'Miami', 'status' => 'active', 'salary' => 86000],
            ['first_name' => 'David', 'last_name' => 'Johnson', 'email' => 'david.j@company.com', 'department' => 'Sales', 'position' => 'Sales Manager', 'phone' => '+1-555-0110', 'location' => 'Denver', 'status' => 'active', 'salary' => 92000],
            ['first_name' => 'Zara', 'last_name' => 'Ahmed', 'email' => 'zara.a@company.com', 'department' => 'Design', 'position' => 'UI Designer', 'phone' => '+1-555-0111', 'location' => 'Portland', 'status' => 'active', 'salary' => 79000],
            ['first_name' => 'Chris', 'last_name' => 'Evans', 'email' => 'chris.e@company.com', 'department' => 'Engineering', 'position' => 'Backend Developer', 'phone' => '+1-555-0112', 'location' => 'Atlanta', 'status' => 'active', 'salary' => 93000],
        ];

        foreach ($employees as $index => $data) {
            Employee::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'employee_code' => 'EMP' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                    'hire_date'     => now()->subMonths(rand(1, 36)),
                ])
            );
        }
    }
}