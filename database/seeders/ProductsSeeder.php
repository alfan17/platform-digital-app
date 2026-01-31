<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Produk Digital - Paket Internet
        Product::create([
            'title' => 'Paket Internet 10GB - Telkomsel',
            'description' => 'Paket internet Telkomsel dengan kuota 10GB berlaku 30 hari. Cocok untuk browsing, streaming, dan aktivitas online sehari-hari.',
            'category' => 'Internet',
            'price' => 25000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Paket Internet 25GB - XL Axiata',
            'description' => 'Paket internet XL Axiata dengan kuota 25GB berlaku 30 hari. Kuota besar untuk kebutuhan internet yang lebih tinggi.',
            'category' => 'Internet',
            'price' => 50000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Paket Internet Unlimited - Indosat',
            'description' => 'Paket internet Indosat dengan kuota unlimited berlaku 7 hari. Tanpa batas kuota untuk penggunaan maksimal.',
            'category' => 'Internet',
            'price' => 35000.00,
            'duration' => 7,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        // Produk Digital - Pulsa
        Product::create([
            'title' => 'Pulsa 10.000',
            'description' => 'Pulsa elektrik senilai Rp 10.000 untuk semua operator. Berlaku untuk semua jaringan GSM.',
            'category' => 'Pulsa',
            'price' => 11000.00,
            'duration' => null,
            'type_duration' => null,
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Pulsa 25.000',
            'description' => 'Pulsa elektrik senilai Rp 25.000 untuk semua operator. Berlaku untuk semua jaringan GSM.',
            'category' => 'Pulsa',
            'price' => 26000.00,
            'duration' => null,
            'type_duration' => null,
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Pulsa 50.000',
            'description' => 'Pulsa elektrik senilai Rp 50.000 untuk semua operator. Berlaku untuk semua jaringan GSM.',
            'category' => 'Pulsa',
            'price' => 51000.00,
            'duration' => null,
            'type_duration' => null,
            'status' => 'active',
        ]);

        // Produk Digital - Streaming
        Product::create([
            'title' => 'Netflix Premium 1 Bulan',
            'description' => 'Langganan Netflix Premium selama 1 bulan. Akses ke semua konten Netflix dengan kualitas 4K.',
            'category' => 'Streaming',
            'price' => 186000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Disney+ Hotstar Premium 1 Bulan',
            'description' => 'Langganan Disney+ Hotstar Premium selama 1 bulan. Akses ke konten Disney, Marvel, Star Wars, dan National Geographic.',
            'category' => 'Streaming',
            'price' => 39000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Spotify Premium 1 Bulan',
            'description' => 'Langganan Spotify Premium selama 1 bulan. Dengarkan musik tanpa iklan dan download offline.',
            'category' => 'Streaming',
            'price' => 55000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        // Produk Digital - Game
        Product::create([
            'title' => 'Steam Wallet 50.000',
            'description' => 'Steam Wallet senilai Rp 50.000 untuk pembelian game dan item di Steam.',
            'category' => 'Game',
            'price' => 50000.00,
            'duration' => null,
            'type_duration' => null,
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Mobile Legends Diamonds 100',
            'description' => 'Diamonds Mobile Legends sebanyak 100 untuk pembelian skin dan item di dalam game.',
            'category' => 'Game',
            'price' => 25000.00,
            'duration' => null,
            'type_duration' => null,
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Free Fire Diamonds 100',
            'description' => 'Diamonds Free Fire sebanyak 100 untuk pembelian skin dan item di dalam game.',
            'category' => 'Game',
            'price' => 20000.00,
            'duration' => null,
            'type_duration' => null,
            'status' => 'active',
        ]);

        // Produk Digital - Voucher
        Product::create([
            'title' => 'Voucher Gojek 20.000',
            'description' => 'Voucher Gojek senilai Rp 20.000 untuk layanan transportasi dan makanan.',
            'category' => 'Voucher',
            'price' => 20000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Voucher Grab 25.000',
            'description' => 'Voucher Grab senilai Rp 25.000 untuk layanan transportasi dan makanan.',
            'category' => 'Voucher',
            'price' => 25000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'active',
        ]);

        // Produk dengan status draft
        Product::create([
            'title' => 'Paket Internet 50GB - Tri',
            'description' => 'Paket internet Tri dengan kuota 50GB berlaku 30 hari. Produk baru yang sedang dalam tahap persiapan.',
            'category' => 'Internet',
            'price' => 75000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'draft',
        ]);

        // Produk dengan status paused
        Product::create([
            'title' => 'Paket Internet 5GB - Smartfren',
            'description' => 'Paket internet Smartfren dengan kuota 5GB berlaku 7 hari. Sementara dihentikan sementara.',
            'category' => 'Internet',
            'price' => 15000.00,
            'duration' => 7,
            'type_duration' => 'days',
            'status' => 'paused',
        ]);

        // Produk dengan status expired
        Product::create([
            'title' => 'Paket Internet 15GB - Axis',
            'description' => 'Paket internet Axis dengan kuota 15GB berlaku 30 hari. Produk yang sudah tidak tersedia.',
            'category' => 'Internet',
            'price' => 35000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'expired',
        ]);

        // Produk dengan status rejected
        Product::create([
            'title' => 'Paket Internet 100GB - Unknown Provider',
            'description' => 'Paket internet dari provider yang tidak dikenal. Produk yang ditolak karena tidak memenuhi standar.',
            'category' => 'Internet',
            'price' => 100000.00,
            'duration' => 30,
            'type_duration' => 'days',
            'status' => 'rejected',
        ]);
    }
}
