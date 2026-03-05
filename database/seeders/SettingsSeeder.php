<?php

namespace Database\Seeders;

use App\Models\Settings;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Settings::create([
            'site_name' => 'E-Commerce Store',
            'layout' => 'default',
            'contact_email' => 'admin@example.com',
            'contact_phone' => '+1234567890',
            'contact_address' => '123 Main Street, City, Country',
            'map' => null,
            'currency_name' => 'USD',
            'currency_icon' => '$',
            'time_zone' => 'UTC',
        ]);
    }
}
