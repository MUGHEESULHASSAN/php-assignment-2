<?php

namespace Database\Seeders;

use App\Models\PaymentSettings;
use Illuminate\Database\Seeder;

class PaymentSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'paypal_mode', 'value' => 'sandbox'],
            ['key' => 'paypal_currency', 'value' => 'USD'],
            ['key' => 'paypal_client_id', 'value' => ''],
            ['key' => 'paypal_client_secret', 'value' => ''],
        ];

        foreach ($settings as $setting) {
            PaymentSettings::create($setting);
        }
    }
}
