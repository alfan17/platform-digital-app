<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data admin
        User::create([
            'name' => 'Admin Platform',
            'email' => 'admin@platform.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'no_telp' => '081234567890',
            'mb_id' => 'MB001',
            'referral_code' => 'ADMIN001',
            'role' => '1', // Admin
        ]);

        // Data user biasa
        User::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'no_telp' => '081234567891',
            'mb_id' => 'MB002',
            'referral_code' => 'REF001',
            'role' => '2', // User biasa
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'no_telp' => '081234567892',
            'mb_id' => 'MB003',
            'referral_code' => 'REF002',
            'role' => '2', // User biasa
        ]);

        // Data user dengan beberapa field nullable
        User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob.wilson@example.com',
            'email_verified_at' => null, // Belum verifikasi
            'password' => Hash::make('password123'),
            'no_telp' => '081234567893',
            'mb_id' => null, // Nullable field
            'referral_code' => null, // Nullable field
            'role' => '2', // User biasa
        ]);

        // Data user dengan referral code yang berbeda
        User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice.johnson@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'no_telp' => '081234567894',
            'mb_id' => 'MB005',
            'referral_code' => 'REF003',
            'role' => '2', // User biasa
        ]);
    }
}
