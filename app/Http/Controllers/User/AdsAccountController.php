<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Screening;

class AdsAccountController extends Controller
{
    /**
     * Menampilkan daftar ads account berdasarkan order
     */
    public function index()
    {
        $userId = Auth::id();

        // Ambil order yang sudah paid atau process
        $orders = Order::with(['details', 'screening'])
            ->where('user_id', $userId)
            ->whereIn('status', ['paid', 'process'])
            ->latest()
            ->get();

        // Format data untuk ditampilkan
        $adsAccounts = [];
        foreach ($orders as $order) {
            foreach ($order->details as $detail) {
                // Hanya tampilkan detail yang merupakan Ads Account
                if (str_contains($detail->item_name, 'Ads Account')) {
                    // Hitung pending ads (ads yang belum ada screening atau screening masih review)
                    $hasScreening = $order->screening !== null;
                    $screeningStatus = $hasScreening ? $order->screening->status : null;
                    $isPending = !$hasScreening || $screeningStatus === 'review';
                    
                    $adsAccounts[] = [
                        'order_id' => $order->id,
                        'order_detail_id' => $detail->id,
                        'invoice_number' => $order->invoice_number,
                        'bm_id' => 'BM-' . str_pad($detail->id, 6, '0', STR_PAD_LEFT), // Generate BM ID dari order detail ID
                        'ads_account' => $detail->item_name,
                        'quantity' => $detail->quantity,
                        'duration' => $detail->duration,
                        'pending_ads' => $isPending ? $detail->quantity : 0,
                        'screening' => $order->screening,
                        'screening_status' => $screeningStatus,
                        'order_status' => $order->status,
                        'created_at' => $order->created_at,
                    ];
                }
            }
        }

        return view('user.adsaccount.index', compact('adsAccounts'));
    }

    /**
     * Menampilkan form upload screening
     */
    public function upload(Order $order)
    {
        // Validasi ownership
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        // Validasi order harus sudah paid atau process
        if (!in_array($order->status, ['paid', 'process'])) {
            return redirect()->route('user.adsaccount.index')
                ->with('error', 'Order harus sudah dibayar terlebih dahulu.');
        }

        $order->load('details', 'screening');

        return view('user.adsaccount.upload', compact('order'));
    }

    /**
     * Menyimpan data screening
     */
    public function store(Request $request, Order $order)
    {
        // Validasi ownership
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        // Validasi order harus sudah paid atau process
        if (!in_array($order->status, ['paid', 'process'])) {
            return redirect()->route('user.adsaccount.index')
                ->with('error', 'Order harus sudah dibayar terlebih dahulu.');
        }

        $request->validate([
            'link_fans_page' => 'nullable|string|max:255',
            'link_website' => 'nullable|string|max:255',
            'link_gdrive' => 'nullable|string|max:255',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
            'foto' => 'nullable|array',
            'foto.*' => 'nullable|string|max:255',
        ]);

        // Cek apakah sudah ada screening
        $screening = $order->screening;

        $data = [
            'link_fans_page' => $request->link_fans_page,
            'link_website' => $request->link_website,
            'link_gdrive' => $request->link_gdrive,
            'description' => $request->description ?? [],
            'foto' => $request->foto ?? [],
            'status' => 'review', // Set status ke review saat upload
        ];

        if ($screening) {
            // Update screening yang sudah ada
            $screening->update($data);
        } else {
            // Buat screening baru
            $data['order_id'] = $order->id;
            Screening::create($data);
        }

        return redirect()->route('user.adsaccount.index')
            ->with('success', 'Screening berhasil diupload dan sedang direview.');
    }
}
