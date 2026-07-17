<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'employees.view', 'employees.create', 'employees.edit', 'employees.delete',
            'projects.view', 'projects.create', 'projects.edit', 'projects.delete',
            'tasks.view', 'tasks.create', 'tasks.edit', 'tasks.delete',
            'files.view', 'files.upload', 'files.delete',
            'analytics.view', 'activity-logs.view',
            'settings.view', 'settings.edit',
            'roles.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Admin role — all permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Manager role
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->givePermissionTo([
            'employees.view', 'employees.create', 'employees.edit',
            'projects.view', 'projects.create', 'projects.edit',
            'tasks.view', 'tasks.create', 'tasks.edit', 'tasks.delete',
            'files.view', 'files.upload', 'analytics.view',
        ]);

        // Employee role
        $employee = Role::firstOrCreate(['name' => 'employee']);
        $employee->givePermissionTo([
            'employees.view',
            'projects.view',
            'tasks.view', 'tasks.create', 'tasks.edit',
            'files.view', 'files.upload',
        ]);

        // Create demo users
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@company.com'],
            [
                'name'      => 'Admin User',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $adminUser->assignRole('admin');

        $managerUser = User::firstOrCreate(
            ['email' => 'manager@company.com'],
            [
                'name'      => 'Manager User',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $managerUser->assignRole('manager');

        $employeeUser = User::firstOrCreate(
            ['email' => 'employee@company.com'],
            [
                'name'      => 'Employee User',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $employeeUser->assignRole('employee');
    }
}