<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TopUpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil data users dan method payments yang sudah ada
        $users = DB::table('users')->pluck('id')->toArray();
        $methodPayments = DB::table('method_payments')->pluck('id')->toArray();

        // Pastikan ada data users dan method payments
        if (empty($users) || empty($methodPayments)) {
            $this->command->warn('Pastikan UserSeeder dan MethodPaymentSeeder sudah dijalankan terlebih dahulu!');
            return;
        }

        // Top Up dengan status pending
        DB::table('top_ups')->insert([
            'user_id' => $users[1], // John Doe
            'transaction_id' => 'TXN' . time() . '001',
            'amount' => 100000.00,
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'pending',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => 'Top up pertama dari user baru',
            'processed_at' => null,
            'completed_at' => null,
            'processed_by' => null,
            'ip_address' => '192.168.1.100',
            'created_at' => Carbon::now()->subHours(2),
            'updated_at' => Carbon::now()->subHours(2),
        ]);

        // Top Up dengan status paid
        DB::table('top_ups')->insert([
            'user_id' => $users[1], // John Doe
            'transaction_id' => 'TXN' . time() . '002',
            'amount' => 250000.00,
            'method_payment_id' => $methodPayments[1], // Mandiri
            'payment_status' => 'paid',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => 'Top up berhasil diproses',
            'processed_at' => Carbon::now()->subHours(1),
            'completed_at' => Carbon::now()->subMinutes(30),
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.101',
            'created_at' => Carbon::now()->subHours(3),
            'updated_at' => Carbon::now()->subMinutes(30),
        ]);

        // Top Up dengan status paid menggunakan e-wallet
        DB::table('top_ups')->insert([
            'user_id' => $users[2], // Jane Smith
            'transaction_id' => 'TXN' . time() . '003',
            'amount' => 50000.00,
            'method_payment_id' => $methodPayments[4], // OVO
            'payment_status' => 'paid',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => 'Top up via OVO berhasil',
            'processed_at' => Carbon::now()->subMinutes(45),
            'completed_at' => Carbon::now()->subMinutes(15),
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.102',
            'created_at' => Carbon::now()->subHours(1),
            'updated_at' => Carbon::now()->subMinutes(15),
        ]);

        // Top Up dengan status failed
        DB::table('top_ups')->insert([
            'user_id' => $users[2], // Jane Smith
            'transaction_id' => 'TXN' . time() . '004',
            'amount' => 75000.00,
            'method_payment_id' => $methodPayments[2], // BRI
            'payment_status' => 'failed',
            'expired_at' => Carbon::now()->subHours(1), // Sudah expired
            'admin_notes' => 'Pembayaran gagal - saldo tidak mencukupi',
            'processed_at' => Carbon::now()->subHours(2),
            'completed_at' => null,
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.103',
            'created_at' => Carbon::now()->subHours(3),
            'updated_at' => Carbon::now()->subHours(2),
        ]);

        // Top Up dengan status refunded
        DB::table('top_ups')->insert([
            'user_id' => $users[3], // Bob Wilson
            'transaction_id' => 'TXN' . time() . '005',
            'amount' => 150000.00,
            'method_payment_id' => $methodPayments[8], // Credit Card
            'payment_status' => 'refunded',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => 'Refund karena kesalahan sistem',
            'processed_at' => Carbon::now()->subDays(1),
            'completed_at' => Carbon::now()->subDays(1),
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.104',
            'created_at' => Carbon::now()->subDays(2),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // Top Up dengan amount besar
        DB::table('top_ups')->insert([
            'user_id' => $users[4], // Alice Johnson
            'transaction_id' => 'TXN' . time() . '006',
            'amount' => 1000000.00,
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'paid',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => 'Top up besar dari user VIP',
            'processed_at' => Carbon::now()->subMinutes(30),
            'completed_at' => Carbon::now()->subMinutes(10),
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.105',
            'created_at' => Carbon::now()->subHours(1),
            'updated_at' => Carbon::now()->subMinutes(10),
        ]);

        // Top Up dengan method payment null (cash/offline)
        DB::table('top_ups')->insert([
            'user_id' => $users[1], // John Doe
            'transaction_id' => 'TXN' . time() . '007',
            'amount' => 30000.00,
            'method_payment_id' => null, // Cash/Offline
            'payment_status' => 'paid',
            'expired_at' => null, // Tidak ada expired untuk cash
            'admin_notes' => 'Top up cash di kantor',
            'processed_at' => Carbon::now()->subDays(1),
            'completed_at' => Carbon::now()->subDays(1),
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.106',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // Top Up yang baru dibuat (pending)
        DB::table('top_ups')->insert([
            'user_id' => $users[2], // Jane Smith
            'transaction_id' => 'TXN' . time() . '008',
            'amount' => 80000.00,
            'method_payment_id' => $methodPayments[5], // DANA
            'payment_status' => 'pending',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => null,
            'processed_at' => null,
            'completed_at' => null,
            'processed_by' => null,
            'ip_address' => '192.168.1.107',
            'created_at' => Carbon::now()->subMinutes(10),
            'updated_at' => Carbon::now()->subMinutes(10),
        ]);

        // Top Up dengan amount kecil
        DB::table('top_ups')->insert([
            'user_id' => $users[3], // Bob Wilson
            'transaction_id' => 'TXN' . time() . '009',
            'amount' => 10000.00,
            'method_payment_id' => $methodPayments[6], // GoPay
            'payment_status' => 'paid',
            'expired_at' => Carbon::now()->addHours(24),
            'admin_notes' => 'Top up minimal untuk testing',
            'processed_at' => Carbon::now()->subMinutes(20),
            'completed_at' => Carbon::now()->subMinutes(5),
            'processed_by' => $users[0], // Admin
            'ip_address' => '192.168.1.108',
            'created_at' => Carbon::now()->subMinutes(30),
            'updated_at' => Carbon::now()->subMinutes(5),
        ]);

        // Top Up yang sudah expired
        DB::table('top_ups')->insert([
            'user_id' => $users[4], // Alice Johnson
            'transaction_id' => 'TXN' . time() . '010',
            'amount' => 200000.00,
            'method_payment_id' => $methodPayments[3], // BNI
            'payment_status' => 'pending',
            'expired_at' => Carbon::now()->subHours(2), // Sudah expired
            'admin_notes' => 'Transaksi expired - tidak ada pembayaran',
            'processed_at' => null,
            'completed_at' => null,
            'processed_by' => null,
            'ip_address' => '192.168.1.109',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);
    }
}
