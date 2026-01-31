<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MethodPayment;

class MethodPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bank BCA
        MethodPayment::create([
            'bank' => 'BCA',
            'owner_name' => 'Bank Central Asia',
            'no_rekening' => '1234567890',
            'tax' => 0.00,
            'fee' => 2500.00,
            'kode_unik' => 100.00,
            'description' => 'Transfer Bank BCA dengan biaya admin Rp 2.500',
            'is_active' => true,
            // 'logo' => 'bca-logo.png',
        ]);

        // Bank Mandiri
        MethodPayment::create([
            'bank' => 'Mandiri',
            'owner_name' => 'Bank Mandiri',
            'no_rekening' => '1234567890',
            'tax' => 0.00,
            'fee' => 2500.00,
            'kode_unik' => 100.00,
            'description' => 'Transfer Bank Mandiri dengan biaya admin Rp 2.500',
            'is_active' => true,
            // 'logo' => 'mandiri-logo.png',
        ]);

        // Bank BRI
        MethodPayment::create([
            'bank' => 'BRI',
            'owner_name' => 'Bank Rakyat Indonesia',
            'no_rekening' => '1234567890',
            'tax' => 0.00,
            'fee' => 2500.00,
            'kode_unik' => 100.00,
            'description' => 'Transfer Bank BRI dengan biaya admin Rp 2.500',
            'is_active' => true,
            // 'logo' => 'bri-logo.png',
        ]);

        // Bank BNI
        MethodPayment::create([
            'bank' => 'BNI',
            'owner_name' => 'Bank Negara Indonesia',
            'no_rekening' => '1234567890',
            'tax' => 0.00,
            'fee' => 2500.00,
            'kode_unik' => 100.00,
            'description' => 'Transfer Bank BNI dengan biaya admin Rp 2.500',
            'is_active' => true,
            // 'logo' => 'bni-logo.png',
        ]);

        // E-Wallet OVO
        MethodPayment::create([
            'bank' => 'OVO',
            'owner_name' => 'OVO Digital',
            'no_rekening' => '1234567890',
            'tax' => 0.00,
            'fee' => 0.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan OVO tanpa biaya admin',
            'is_active' => true,
            // 'logo' => 'ovo-logo.png',
        ]);

        // E-Wallet DANA
        MethodPayment::create([
            'bank' => 'DANA',
            'owner_name' => 'DANA Digital',
            'tax' => 0.00,
            'fee' => 0.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan DANA tanpa biaya admin',
            'is_active' => true,
            // 'logo' => 'dana-logo.png',
        ]);

        // E-Wallet GoPay
        MethodPayment::create([
            'bank' => 'GoPay',
            'owner_name' => 'GoPay Digital',
            'tax' => 0.00,
            'fee' => 0.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan GoPay tanpa biaya admin',
            'is_active' => true,
            // 'logo' => 'gopay-logo.png',
        ]);

        // E-Wallet ShopeePay
        MethodPayment::create([
            'bank' => 'ShopeePay',
            'owner_name' => 'ShopeePay Digital',
            'tax' => 0.00,
            'fee' => 0.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan ShopeePay tanpa biaya admin',
            'is_active' => true,
            // 'logo' => 'shopeepay-logo.png',
        ]);

        // Credit Card
        MethodPayment::create([
            'bank' => 'Credit Card',
            'owner_name' => 'Credit Card Payment',
            'tax' => 2.50,
            'fee' => 0.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan Credit Card dengan pajak 2.5%',
            'is_active' => true,
            // 'logo' => 'creditcard-logo.png',
        ]);

        // QRIS
        MethodPayment::create([
            'bank' => 'QRIS',
            'owner_name' => 'QRIS Payment',
            'tax' => 0.00,
            'fee' => 0.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan QRIS tanpa biaya admin',
            'is_active' => true,
            // 'logo' => 'qris-logo.png',
        ]);

        // Metode pembayaran yang tidak aktif
        MethodPayment::create([
            'bank' => 'PayPal',
            'owner_name' => 'PayPal International',
            'tax' => 3.00,
            'fee' => 5000.00,
            'kode_unik' => 100.00,
            'description' => 'Pembayaran menggunakan PayPal dengan pajak 3% dan biaya admin Rp 5.000',
            'is_active' => false,
            // 'logo' => 'paypal-logo.png',
        ]);
    }
}
