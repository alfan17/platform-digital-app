<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MethodPayment;
use App\Models\TopUp;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TopupController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query topup berdasarkan user yang login
        $query = TopUp::where('user_id', $user->id)
            ->with('methodPayment')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'success') {
                // Jika success, berarti status 'paid'
                $query->where('payment_status', 'success');
            } else {
                $query->where('payment_status', $request->status);
            }
        }

        // Filter berdasarkan pencarian transaction ID
        if ($request->filled('search')) {
            $query->where('transaction_id', 'like', '%' . $request->search . '%');
        }

        // Cek expired status - update status jika sudah expired
        $now = Carbon::now();
        TopUp::where('user_id', $user->id)
            ->where('payment_status', 'pending')
            ->where('expired_at', '<', $now)
            ->update(['payment_status' => 'expired']);

        $topUps = $query->paginate(15);

        return view('user.topup.index', compact('user', 'topUps'));
    }
    /**
     * Menampilkan form untuk membuat topup baru
     */
    public function create()
    {
        $user = Auth::user();
        $methodPayments = MethodPayment::where('is_active', true)->get();

        return view('user.topup.create', compact('user', 'methodPayments'));
    }

    /**
     * Menyimpan data topup baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'method_payment_id' => 'required|exists:method_payments,id',
        ], [
            'amount.required' => 'Nominal top up harus diisi',
            'amount.numeric' => 'Nominal harus berupa angka',
            'amount.min' => 'Nominal minimal Rp 10.000',
            'method_payment_id.required' => 'Metode pembayaran harus dipilih',
            'method_payment_id.exists' => 'Metode pembayaran tidak valid',
        ]);

        try {
            $user = Auth::user();
            $methodPayment = MethodPayment::findOrFail($request->method_payment_id);

            // Generate transaction ID
            $transactionId = 'TU-' . date('YmdHis') . rand(1000, 9999);

            // Hitung total dengan fee dan tax
            $amount = $request->amount;
            $fee = $methodPayment->fee ?? 0;
            $tax = $methodPayment->tax ?? 0;

            // Jika tax dalam persen, hitung dari amount
            $taxAmount = ($tax > 0 && $tax < 100) ? ($amount * $tax / 100) : $tax;
            $totalAmount = $amount + $fee + $taxAmount;

            // Set expired time (misalnya 24 jam dari sekarang)
            $expiredAt = Carbon::now()->addHours(24);

            // Buat topup
            $topUp = TopUp::create([
                'user_id' => $user->id,
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'total_amount' => $totalAmount,
                'method_payment_id' => $request->method_payment_id,
                'payment_status' => 'pending',
                'expired_at' => $expiredAt,
                'ip_address' => $request->ip(),
            ]);

            Log::channel('mutations')->info('Top up berhasil dibuat: ' . $transactionId . ' - Jumlah: ' . $amount . ' - User Name: ' . $user->name . ' - User ID: ' . $user->id);

            return redirect()->route('user.topup.index')
                ->with('title', 'Success')
                ->with('text', 'Top up berhasil dibuat. Silakan lakukan pembayaran.')
                ->with('icon', 'success');
        } catch (\Throwable $th) {
            return redirect()->route('user.topup.index')
                ->with('title', 'Error')
                ->with('text', 'Top up gagal dibuat. Silakan coba lagi.')
                ->with('icon', 'error');
        }
    }

    /**
     * Menampilkan halaman detail pembayaran
     */
    public function payment($id)
    {
        $user = Auth::user();
        $topUp = TopUp::where('user_id', $user->id)
            ->with('methodPayment')
            ->findOrFail($id);
        // dd($topUp);

        // Cek apakah topup masih bisa dibayar
        if ($topUp->payment_status !== 'pending') {
            return redirect()->route('user.topup.index')
                ->with('title', 'Error')
                ->with('text', 'Top up ini sudah tidak dapat dibayar.')
                ->with('icon', 'error');
        }

        if ($topUp->expired_at && $topUp->expired_at->isPast()) {
            return redirect()->route('user.topup.index')
                ->with('title', 'Error')
                ->with('text', 'Top up ini sudah expired.')
                ->with('icon', 'error');
        }

        return view('user.topup.payment', compact('topUp', 'user'));
    }

    /**
     * Menyimpan bukti pembayaran
     */
    public function uploadProof(Request $request, $id)
    {
        $user = Auth::user();
        $topUp = TopUp::where('user_id', $user->id)
            ->findOrFail($id);

        // Validasi
        $request->validate([
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'proof_of_payment.required' => 'Bukti pembayaran harus diupload',
            'proof_of_payment.image' => 'File harus berupa gambar',
            'proof_of_payment.mimes' => 'Format file harus jpeg, png, jpg, atau gif',
            'proof_of_payment.max' => 'Ukuran file maksimal 2MB',
        ]);

        // Cek apakah topup masih bisa dibayar
        if ($topUp->payment_status !== 'pending') {
            return redirect()->route('user.topup.index')
                ->with('title', 'Error')
                ->with('text', 'Top up ini sudah tidak dapat dibayar.')
                ->with('icon', 'error');
        }

        if ($topUp->expired_at && $topUp->expired_at->isPast()) {
            return redirect()->route('user.topup.index')
                ->with('title', 'Error')
                ->with('text', 'Top up ini sudah expired.')
                ->with('icon', 'error');
        }

        // Upload bukti pembayaran
        if ($request->hasFile('proof_of_payment')) {
            // Hapus bukti lama jika ada
            if ($topUp->proof_of_payment) {
                Storage::disk('public')->delete($topUp->proof_of_payment);
            }

            $proofPath = $request->file('proof_of_payment')->store('topup_proofs', 'public');
            $topUp->proof_of_payment = $proofPath;
            $topUp->save();
        }

        return redirect()->route('user.topup.index')
            ->with('title', 'Success')
            ->with('text', 'Bukti pembayaran berhasil diupload. Menunggu konfirmasi admin.')
            ->with('icon', 'success');
    }
}
