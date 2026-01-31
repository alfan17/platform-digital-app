<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil data yang sudah ada
        $users = DB::table('users')->pluck('id')->toArray();
        $products = DB::table('products')->pluck('id')->toArray();
        $methodPayments = DB::table('method_payments')->pluck('id')->toArray();
        $topUps = DB::table('top_ups')->where('payment_status', 'paid')->get();

        // Pastikan ada data yang diperlukan
        if (empty($users) || empty($products) || empty($methodPayments)) {
            $this->command->warn('Pastikan UserSeeder, ProductsSeeder, MethodPaymentSeeder, dan TopUpSeeder sudah dijalankan terlebih dahulu!');
            return;
        }

        // Transaksi dari user yang sudah melakukan top up berhasil
        $transactionCounter = 1;

        // Transaksi 1: John Doe membeli paket internet
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[1], // John Doe
            'product_id' => $products[0], // Paket Internet 10GB - Telkomsel
            'transaction_invoice' => 'TXN' . time() . 'T001',
            'order_id' => 'ORD' . time() . '001',
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'paid',
            'quantity' => 1,
            'total_price' => 25000, // Harga produk
            'created_at' => Carbon::now()->subHours(2),
            'updated_at' => Carbon::now()->subHours(2),
        ]);

        // Transaksi 2: John Doe membeli pulsa
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[1], // John Doe
            'product_id' => $products[3], // Pulsa 10.000
            'transaction_invoice' => 'TXN' . time() . 'T002',
            'order_id' => 'ORD' . time() . '002',
            'method_payment_id' => $methodPayments[1], // Mandiri
            'payment_status' => 'paid',
            'quantity' => 2, // Beli 2 pulsa
            'total_price' => 22000, // 2 x 11.000
            'created_at' => Carbon::now()->subHours(1),
            'updated_at' => Carbon::now()->subHours(1),
        ]);

        // Transaksi 3: Jane Smith membeli Netflix Premium
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[2], // Jane Smith
            'product_id' => $products[6], // Netflix Premium 1 Bulan
            'transaction_invoice' => 'TXN' . time() . 'T003',
            'order_id' => 'ORD' . time() . '003',
            'method_payment_id' => $methodPayments[4], // OVO
            'payment_status' => 'paid',
            'quantity' => 1,
            'total_price' => 186000,
            'created_at' => Carbon::now()->subMinutes(45),
            'updated_at' => Carbon::now()->subMinutes(45),
        ]);

        // Transaksi 4: Jane Smith membeli paket internet XL
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[2], // Jane Smith
            'product_id' => $products[1], // Paket Internet 25GB - XL Axiata
            'transaction_invoice' => 'TXN' . time() . 'T004',
            'order_id' => 'ORD' . time() . '004',
            'method_payment_id' => $methodPayments[4], // OVO
            'payment_status' => 'paid',
            'quantity' => 1,
            'total_price' => 50000,
            'created_at' => Carbon::now()->subMinutes(30),
            'updated_at' => Carbon::now()->subMinutes(30),
        ]);

        // Transaksi 5: Bob Wilson membeli Spotify Premium
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[3], // Bob Wilson
            'product_id' => $products[8], // Spotify Premium 1 Bulan
            'transaction_invoice' => 'TXN' . time() . 'T005',
            'order_id' => 'ORD' . time() . '005',
            'method_payment_id' => $methodPayments[8], // Credit Card
            'payment_status' => 'refunded', // Di-refund
            'quantity' => 1,
            'total_price' => 55000,
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // Transaksi 6: Alice Johnson membeli Steam Wallet
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[4], // Alice Johnson
            'product_id' => $products[9], // Steam Wallet 50.000
            'transaction_invoice' => 'TXN' . time() . 'T006',
            'order_id' => 'ORD' . time() . '006',
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'paid',
            'quantity' => 2, // Beli 2 Steam Wallet
            'total_price' => 100000, // 2 x 50.000
            'created_at' => Carbon::now()->subMinutes(30),
            'updated_at' => Carbon::now()->subMinutes(30),
        ]);

        // Transaksi 7: Alice Johnson membeli Mobile Legends Diamonds
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[4], // Alice Johnson
            'product_id' => $products[10], // Mobile Legends Diamonds 100
            'transaction_invoice' => 'TXN' . time() . 'T007',
            'order_id' => 'ORD' . time() . '007',
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'paid',
            'quantity' => 5, // Beli 5 pack diamonds
            'total_price' => 125000, // 5 x 25.000
            'created_at' => Carbon::now()->subMinutes(15),
            'updated_at' => Carbon::now()->subMinutes(15),
        ]);

        // Transaksi 8: John Doe membeli voucher Gojek
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[1], // John Doe
            'product_id' => $products[12], // Voucher Gojek 20.000
            'transaction_invoice' => 'TXN' . time() . 'T008',
            'order_id' => 'ORD' . time() . '008',
            'method_payment_id' => null, // Cash/Offline
            'payment_status' => 'paid',
            'quantity' => 1,
            'total_price' => 20000,
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // Transaksi 9: Jane Smith membeli Disney+ Hotstar
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[2], // Jane Smith
            'product_id' => $products[7], // Disney+ Hotstar Premium 1 Bulan
            'transaction_invoice' => 'TXN' . time() . 'T009',
            'order_id' => 'ORD' . time() . '009',
            'method_payment_id' => $methodPayments[5], // DANA
            'payment_status' => 'pending', // Masih pending
            'quantity' => 1,
            'total_price' => 39000,
            'created_at' => Carbon::now()->subMinutes(10),
            'updated_at' => Carbon::now()->subMinutes(10),
        ]);

        // Transaksi 10: Bob Wilson membeli Free Fire Diamonds
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[3], // Bob Wilson
            'product_id' => $products[11], // Free Fire Diamonds 100
            'transaction_invoice' => 'TXN' . time() . 'T010',
            'order_id' => 'ORD' . time() . '010',
            'method_payment_id' => $methodPayments[6], // GoPay
            'payment_status' => 'paid',
            'quantity' => 3, // Beli 3 pack diamonds
            'total_price' => 60000, // 3 x 20.000
            'created_at' => Carbon::now()->subMinutes(20),
            'updated_at' => Carbon::now()->subMinutes(5),
        ]);

        // Transaksi 11: Alice Johnson membeli paket internet unlimited
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[4], // Alice Johnson
            'product_id' => $products[2], // Paket Internet Unlimited - Indosat
            'transaction_invoice' => 'TXN' . time() . 'T011',
            'order_id' => 'ORD' . time() . '011',
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'paid',
            'quantity' => 1,
            'total_price' => 35000,
            'created_at' => Carbon::now()->subMinutes(10),
            'updated_at' => Carbon::now()->subMinutes(10),
        ]);

        // Transaksi 12: John Doe membeli pulsa 50.000 (gagal)
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[1], // John Doe
            'product_id' => $products[5], // Pulsa 50.000
            'transaction_invoice' => 'TXN' . time() . 'T012',
            'order_id' => 'ORD' . time() . '012',
            'method_payment_id' => $methodPayments[2], // BRI
            'payment_status' => 'failed', // Gagal
            'quantity' => 1,
            'total_price' => 51000,
            'created_at' => Carbon::now()->subHours(3),
            'updated_at' => Carbon::now()->subHours(3),
        ]);

        // Transaksi 13: Jane Smith membeli voucher Grab
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[2], // Jane Smith
            'product_id' => $products[13], // Voucher Grab 25.000
            'transaction_invoice' => 'TXN' . time() . 'T013',
            'order_id' => 'ORD' . time() . '013',
            'method_payment_id' => $methodPayments[5], // DANA
            'payment_status' => 'paid',
            'quantity' => 2, // Beli 2 voucher
            'total_price' => 50000, // 2 x 25.000
            'created_at' => Carbon::now()->subMinutes(5),
            'updated_at' => Carbon::now()->subMinutes(5),
        ]);

        // Transaksi 14: Bob Wilson membeli pulsa 25.000
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[3], // Bob Wilson
            'product_id' => $products[4], // Pulsa 25.000
            'transaction_invoice' => 'TXN' . time() . 'T014',
            'order_id' => 'ORD' . time() . '014',
            'method_payment_id' => $methodPayments[6], // GoPay
            'payment_status' => 'paid',
            'quantity' => 1,
            'total_price' => 26000,
            'created_at' => Carbon::now()->subMinutes(30),
            'updated_at' => Carbon::now()->subMinutes(30),
        ]);

        // Transaksi 15: Alice Johnson membeli produk dengan status draft (akan gagal)
        DB::table('transaction_history')->insert([
            'invoice_number' => 'INV' . date('Ymd') . str_pad($transactionCounter++, 4, '0', STR_PAD_LEFT),
            'user_id' => $users[4], // Alice Johnson
            'product_id' => $products[15], // Paket Internet 50GB - Tri (draft)
            'transaction_invoice' => 'TXN' . time() . 'T015',
            'order_id' => 'ORD' . time() . '015',
            'method_payment_id' => $methodPayments[0], // BCA
            'payment_status' => 'failed', // Gagal karena produk draft
            'quantity' => 1,
            'total_price' => 75000,
            'created_at' => Carbon::now()->subMinutes(45),
            'updated_at' => Carbon::now()->subMinutes(45),
        ]);
    }
}
