<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin LKD',
            'email' => 'wirawan.aang5@gmail.com',
            'password' => bcrypt('A4n6w!r4w4n'),
            'role' => 'admin',
            'nik' => '1234567890123456',
            'alamat' => 'Alamat Admin',
            'kode' => 'ABC12',
            'phone' => '081234567890',
			'is_approved' => '1',
        ]);
    }
}
