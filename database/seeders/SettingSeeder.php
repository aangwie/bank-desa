<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Setting::updateOrCreate(['key' => 'interest_rate'], ['value' => '2.0']);
        \App\Models\Setting::updateOrCreate(['key' => 'savings_rate'], ['value' => '1.0']);
    }
}
