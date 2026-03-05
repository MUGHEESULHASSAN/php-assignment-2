<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'image' => '',
            'status' => 'approved',
            'contact' => '',
            'created_by' => '',
            'address' => '',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Assign super_admin role
        $admin->assignRole('super_admin');
    }
}
