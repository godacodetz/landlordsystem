<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsTableSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'language', 'value' => 'en'],
            ['key' => 'timezone', 'value' => 'Africa/Dar_es_Salaam'],
            ['key' => 'notify_email', 'value' => '1'],
            ['key' => 'notify_sms', 'value' => '0'],
            ['key' => 'invoice_prefix', 'value' => 'INV-'],
            ['key' => 'invoice_footer', 'value' => 'Thank you for your business!'],
        ];

        foreach ($defaults as $item) {
            Setting::updateOrCreate(['user_id' => null, 'key' => $item['key']], ['value' => $item['value']]);
        }
    }
}
