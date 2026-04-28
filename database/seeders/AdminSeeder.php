<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'id_admin' => 'ADM001',
                'nama' => 'Super Administrator',
                'no_wa' => '081234567890',
                'email' => 'superadmin@erecord.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'id_admin' => 'ADM002',
                'nama' => 'Admin Lab',
                'no_wa' => '081234567891',
                'email' => 'lab@erecord.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'id_admin' => 'ADM003',
                'nama' => 'Admin Inventaris',
                'no_wa' => '081234567892',
                'email' => 'inventaris@erecord.com',
                'password' => Hash::make('admin123'),
            ],
        ];

        foreach ($admins as $admin) {
            Admin::updateOrCreate(
                ['id_admin' => $admin['id_admin']],
                $admin
            );
        }

        $this->command->info('Admin seeder completed. Total: ' . count($admins) . ' admin accounts created.');
    }
}