<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Helpers\SaldoHelper;


class BuyadsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get active products for ads account
        $products = \App\Models\Product::where('status', 'active')->get();

        return view('user.buyads', compact('user', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'adsCount' => 'required|integer|min:1',
            'syncDuration' => 'required|boolean',
        ]);

        $items = $validated['items'];
        $syncDuration = $validated['syncDuration'];
        $adsCount = $validated['adsCount'];

        $totalItem = 0;
        foreach ($items as $item) {
            if (!isset($item['quantity']) || (int) $item['quantity'] < 1) {
                continue;
            }
            $totalItem += (int) $item['quantity'];
        }


        if ($totalItem < 1) {
            return response()->json([
                'text' => 'Tidak ada item yang valid.',
                'icon' => 'error',
                'title' => 'Gagal',
            ], 422);
        }

        $userId = Auth::id();
        $unitPrice = 500000; // harga per bulan per item sesuai tampilan

        // Hitung total harga sebelum membuat order
        $grandTotal = 0;
        if ($syncDuration) {
            // Durasi disamakan: gunakan adsCount sebagai durasi (bulan) untuk semua akun
            $numAccounts = (int) ($items[1]['quantity'] ?? $totalItem);
            if ($numAccounts > 0) {
                $duration = (int) $adsCount;
                $grandTotal = $unitPrice * $numAccounts * $duration;
            }
        } else {
            // Durasi per item: setiap item mewakili 1 akun dengan durasi = quantity
            foreach ($items as $item) {
                $months = (int) ($item['quantity'] ?? 0);
                if ($months < 1) {
                    continue;
                }
                $grandTotal += $unitPrice * $months;
            }
        }

        if ($grandTotal <= 0) {
            return response()->json([
                'text' => 'Total harga tidak valid.',
                'icon' => 'error',
                'title' => 'Gagal',
            ], 422);
        }

        // Cek saldo user sebelum membuat order
        // $user = User::findOrFail($userId);
        // if ($user->saldo < $grandTotal) {
        //     return response()->json([
        //         'text' => 'Saldo tidak cukup. Saldo Anda: Rp ' . number_format($user->saldo, 0, ',', '.') . ', dibutuhkan: Rp ' . number_format($grandTotal, 0, ',', '.'),
        //         'icon' => 'error',
        //         'title' => 'Saldo Tidak Cukup',
        //     ], 422);
        // }

        return DB::transaction(function () use ($userId, $syncDuration, $totalItem, $items, $unitPrice, $adsCount, $grandTotal) {
            $order = Order::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . $userId,
                'user_id' => $userId,
                'same_duration' => $syncDuration ? 1 : 0,
                'total_item' => $totalItem,
                'status' => 'pending',
            ]);

            $index = 1;
            if ($syncDuration) {
                // Durasi disamakan: gunakan adsCount sebagai durasi (bulan) untuk semua akun
                $numAccounts = (int) ($items[1]['quantity'] ?? $totalItem);
                if ($numAccounts > 0) {
                    $duration = (int) $adsCount;
                    $price = $unitPrice;
                    $totalPrice = $price * $numAccounts * $duration;

                    OrderDetail::create([
                        'order_id' => $order->id,
                        'item_name' => 'Ads Account',
                        'quantity' => $numAccounts, // jumlah akun
                        'duration' => $duration, // bulan
                        'price' => $price,
                        'total_price' => $totalPrice,
                    ]);
                }
            } else {
                // Durasi per item: setiap item mewakili 1 akun dengan durasi = quantity
                foreach ($items as $key => $item) {
                    $months = (int) ($item['quantity'] ?? 0);
                    if ($months < 1) {
                        continue;
                    }

                    $price = $unitPrice;
                    $totalPrice = $price * $months;

                    OrderDetail::create([
                        'order_id' => $order->id,
                        'item_name' => 'Ads Account ' . $index,
                        'quantity' => 1, // 1 akun per item
                        'duration' => $months, // bulan
                        'price' => $price,
                        'total_price' => $totalPrice,
                    ]);

                    $index++;
                }
            }

            // Kurangi saldo dan buat mutation
            // $description = 'Pembelian Ads Account - Invoice: ' . $order->invoice_number . ' - Total: Rp ' . number_format($grandTotal, 0, ',', '.');
            // SaldoHelper::kurangiSaldo($userId, $grandTotal, $description);

            return response()->json([
                'text' => 'Order berhasil dibuat',
                'icon' => 'success',
                'title' => 'Berhasil',
                'redirect' => route('user.transaction.index'),
            ], 201);
            // return response()->json([
            //     'text' => 'Order berhasil dibuat dan saldo telah dikurangi',
            //     'icon' => 'success',
            //     'title' => 'Berhasil',
            //     'redirect' => route('user.transaction.index'),
            // ], 201);
        });
    }
}
