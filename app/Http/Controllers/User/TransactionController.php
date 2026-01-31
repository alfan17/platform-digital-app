<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Helpers\SaldoHelper;
use Illuminate\Support\Facades\Response;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $status = $request->query('status');
        $allowedStatuses = ['pending', 'paid', 'process', 'expired'];

        $query = Order::with('details')
            ->where('user_id', $userId);

        if ($status && in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->get();

        return view('user.transaction.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $order->load('details');

        return view('user.transaction.show', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        // Validasi ownership
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        // Validasi status harus pending
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi ini sudah tidak dapat dibayar.'
            ], 400);
        }

        // Validasi input
        $request->validate([
            'password' => 'required|string'
        ], [
            'password.required' => 'Password harus diisi.'
        ]);

        // Validasi password
        if (!Hash::check($request->password, Auth::user()->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password salah.'
            ], 401);
        }

        try {
            DB::beginTransaction();

            // Hitung total pembayaran dari order details
            $order->load('details');
            $totalAmount = $order->details->sum('total_price');

            // Ambil user data terbaru untuk mendapatkan saldo terkini
            $user = \App\Models\User::find(Auth::id());

            // Cek saldo
            if ($user->saldo < $totalAmount) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Saldo tidak cukup. Saldo Anda: Rp ' . number_format($user->saldo, 0, ',', '.')
                ], 400);
            }

            // Kurangi saldo menggunakan SaldoHelper
            SaldoHelper::kurangiSaldo(
                $user->id,
                $totalAmount,
                'Pembayaran transaksi ' . $order->invoice_number
            );

            // Update status order menjadi paid
            $order->update([
                'status' => 'paid'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dilakukan.',
                'redirect' => route('user.transaction.show', $order->id)
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadProof(Order $order)
    {
        // Validasi ownership
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        // Hanya bisa download jika sudah dibayar
        if ($order->status !== 'paid') {
            abort(403, 'Bukti transaksi hanya tersedia untuk transaksi yang sudah dibayar.');
        }

        $order->load('details', 'user');
        $grandTotal = $order->details->sum('total_price');

        // Generate bukti transaksi sebagai image
        $image = $this->generateTransactionProof($order, $grandTotal);

        $filename = 'Bukti_Transaksi_' . $order->invoice_number . '.png';

        return Response::make($image)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function generateTransactionProof(Order $order, $grandTotal)
    {
        // Ukuran image
        $width = 800;
        $height = 1000;
        $padding = 40;
        $lineHeight = 30;

        // Buat image
        $image = imagecreatetruecolor($width, $height);

        // Warna
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $gray = imagecolorallocate($image, 128, 128, 128);
        $blue = imagecolorallocate($image, 59, 130, 246);
        $green = imagecolorallocate($image, 34, 197, 94);
        $lightGray = imagecolorallocate($image, 240, 240, 240);

        // Background putih
        imagefilledrectangle($image, 0, 0, $width, $height, $white);

        // Header dengan background biru
        $headerHeight = 120;
        imagefilledrectangle($image, 0, 0, $width, $headerHeight, $blue);

        // Font path (gunakan built-in font untuk kompatibilitas)
        $font = 5; // Built-in font
        $fontSmall = 4;
        $fontLarge = 5;

        // Judul
        $title = "BUKTI TRANSAKSI";
        $titleWidth = strlen($title) * imagefontwidth($fontLarge);
        $titleX = ($width - $titleWidth) / 2;
        imagestring($image, $fontLarge, $titleX, 30, $title, $white);

        // Informasi transaksi
        $y = $headerHeight + $padding;

        // Invoice Number
        $text = "Invoice: " . $order->invoice_number;
        imagestring($image, $font, $padding, $y, $text, $black);
        $y += $lineHeight + 10;

        // Tanggal
        $text = "Tanggal: " . $order->created_at->locale('id')->translatedFormat('d F Y H:i');
        imagestring($image, $font, $padding, $y, $text, $gray);
        $y += $lineHeight + 10;

        // Nama User
        $text = "Nama: " . $order->user->name;
        imagestring($image, $font, $padding, $y, $text, $black);
        $y += $lineHeight + 10;

        // Email User
        $text = "Email: " . $order->user->email;
        imagestring($image, $font, $padding, $y, $text, $gray);
        $y += $lineHeight + 20;

        // Garis pemisah
        imageline($image, $padding, $y, $width - $padding, $y, $gray);
        $y += 20;

        // Header tabel detail
        imagestring($image, $font, $padding, $y, "RINCIAN PEMBELIAN", $black);
        $y += $lineHeight + 10;

        // Background untuk header tabel
        $tableHeaderY = $y;
        imagefilledrectangle($image, $padding, $y - 5, $width - $padding, $y + $lineHeight + 5, $lightGray);

        imagestring($image, $fontSmall, $padding, $y, "Item", $black);
        imagestring($image, $fontSmall, $width - 200, $y, "Total", $black);
        $y += $lineHeight + 15;

        // Detail items
        foreach ($order->details as $detail) {
            $itemText = $detail->item_name;
            $qtyText = "Qty: " . $detail->quantity . " | Durasi: " . $detail->duration . " bulan";
            $totalText = "Rp " . number_format($detail->total_price, 0, ',', '.');

            // Potong text jika terlalu panjang
            if (strlen($itemText) > 40) {
                $itemText = substr($itemText, 0, 37) . '...';
            }

            imagestring($image, $fontSmall, $padding, $y, $itemText, $black);
            $y += $lineHeight - 5;
            imagestring($image, $fontSmall, $padding + 10, $y, $qtyText, $gray);
            imagestring($image, $fontSmall, $width - 200, $y - ($lineHeight - 5), $totalText, $black);
            $y += $lineHeight + 10;
        }

        // Garis pemisah total
        imageline($image, $padding, $y, $width - $padding, $y, $gray);
        $y += 20;

        // Total pembayaran
        imagestring($image, $font, $padding, $y, "TOTAL PEMBAYARAN", $black);
        $totalText = "Rp " . number_format($grandTotal, 0, ',', '.');
        $totalX = $width - $padding - (strlen($totalText) * imagefontwidth($font));
        imagestring($image, $font, $totalX, $y, $totalText, $blue);
        $y += $lineHeight + 20;

        // Status
        $statusText = "Status: SUDAH DIBAYAR";
        $statusTextWidth = strlen($statusText) * imagefontwidth($fontLarge);
        $statusX = ($width - $statusTextWidth) / 2;
        $statusBoxWidth = $statusTextWidth + 20;
        $statusBoxX = $statusX - 10;
        imagefilledrectangle($image, $statusBoxX, $y - 5, $statusBoxX + $statusBoxWidth, $y + $lineHeight + 5, $green);
        imagestring($image, $fontLarge, $statusX, $y, $statusText, $white);
        $y += $lineHeight + 40;

        // Footer
        $footerText = "Terima kasih telah melakukan transaksi";
        $footerX = ($width - strlen($footerText) * imagefontwidth($fontSmall)) / 2;
        imagestring($image, $fontSmall, $footerX, $y, $footerText, $gray);

        // Output image
        ob_start();
        imagepng($image);
        $imageData = ob_get_contents();
        ob_end_clean();
        imagedestroy($image);

        return $imageData;
    }
}
