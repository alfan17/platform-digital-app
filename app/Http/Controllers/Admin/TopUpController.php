<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\TopUp;
use App\Models\User;
use App\Models\MethodPayment;
use App\Models\Mutation;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Helpers\SaldoHelper;
use App\Exports\TopUpExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TopUpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Filter berdasarkan tahun jika ada (untuk statistik dan tabel)
        $year = $request->filled('stats_year') ? $request->stats_year : date('Y');

        $query = TopUp::with(['user', 'methodPayment', 'processedBy']);

        // Filter berdasarkan tahun
        if ($request->filled('stats_year')) {
            $query->whereYear('created_at', $year);
        }

        // Search berdasarkan keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('methodPayment', function ($methodQuery) use ($search) {
                        $methodQuery->where('bank', 'like', "%{$search}%");
                        // ->orWhere('nama_bank', 'like', "%{$search}%");
                    });
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $topUps = $query->paginate(15);

        // Statistik - menggunakan query yang sama dengan filter tahun
        $statsQuery = TopUp::query();
        if ($request->filled('stats_year')) {
            $statsQuery->whereYear('created_at', $year);
        }

        $stats = [
            'total' => $statsQuery->count(),
            'pending' => (clone $statsQuery)->byStatus('pending')->count(),
            'success' => (clone $statsQuery)->byStatus('success')->count(),
            'expired' => (clone $statsQuery)->byStatus('expired')->count(),
            'total_amount' => (clone $statsQuery)->byStatus('success')->sum('amount'),
            'year' => $year,
        ];

        return view('admin.top_up.index', compact('topUps', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::select('id', 'name')->get();
        $methodPayments = MethodPayment::where('is_active', true)->get();

        return view('admin.top_up.create', compact('users', 'methodPayments'));
    }

    /**
     * Filter data.
     */
    public function search()
    {
        $users = User::select('id', 'name')->get();
        $methodPayments = MethodPayment::where('is_active', true)->get();

        return view('admin.top_up.search', compact('users', 'methodPayments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1000',
            'method_payment_id' => 'nullable|exists:method_payments,id',
            'payment_status' => 'required|in:pending,success,failed,refunded',
            'expired_at' => 'nullable|date|after:now',
            'admin_notes' => 'nullable|string|max:255',
            'ip_address' => 'nullable|ip',
        ]);

        $topUp = TopUp::create([
            'user_id' => $request->user_id,
            'transaction_id' => 'TXN' . time() . rand(1000, 9999),
            'amount' => $request->amount,
            'method_payment_id' => $request->method_payment_id,
            'payment_status' => $request->payment_status,
            'expired_at' => $request->expired_at,
            'admin_notes' => $request->admin_notes,
            'ip_address' => $request->ip_address ?? request()->ip(),
        ]);

        return redirect()->route('top-up.index')->with('success', 'Top up berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TopUp $topUp)
    {
        $topUp->load(['user', 'methodPayment', 'processedBy']);

        return view('admin.top_up.show', compact('topUp'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TopUp $topUp)
    {
        $users = User::select('id', 'name')->get();
        $methodPayments = MethodPayment::where('is_active', true)->get();

        return view('admin.top_up.edit', compact('topUp', 'users', 'methodPayments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TopUp $topUp)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1000',
            'method_payment_id' => 'nullable|exists:method_payments,id',
            // 'payment_status' => 'required|in:pending,success,failed,refunded',
            'expired_at' => 'nullable|date',
            // 'admin_notes' => 'nullable|string|max:255',
            // 'processed_at' => 'nullable|date',
            // 'completed_at' => 'nullable|date',
            // 'processed_by' => 'nullable|exists:users,id',
        ]);

        $data = [
            'amount' => $request->amount,
            'method_payment_id' => $request->method_payment_id,
            'payment_status' => $request->payment_status,
            'expired_at' => $request->expired_at,
        ];

        $topUp->update($data);

        return redirect()->route('top-up.edit', $topUp->id)->with('title', 'Success')->with('text', 'Top up berhasil diperbarui.')->with('icon', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TopUp $topUp)
    {
        $topUp->delete();

        return redirect()->route('top-up.index')->with('success', 'Top up berhasil dihapus.');
    }

    /**
     * Validasi dan proses top up
     */
    public function validateTopUp(Request $request, TopUp $topUp)
    {
        // Validasi hanya bisa dilakukan jika status masih pending
        if ($topUp->payment_status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Top up ini sudah diproses atau tidak dapat divalidasi.',
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Validasi top up dengan menambah saldo user
            $description = 'Top up berhasil - Transaction ID: ' . $topUp->transaction_id . ' - Jumlah: Rp ' . number_format($topUp->amount, 0, ',', '.');

            SaldoHelper::tambahSaldo($topUp->user_id, $topUp->amount, $description);

            // Update status top up menjadi success
            $topUp->update([
                'payment_status' => 'success',
                'processed_by' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Top up berhasil divalidasi dan saldo user telah ditambahkan.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses validasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Unvalidasi top up - menghapus mutation dan mengurangi saldo
     */
    public function unvalidateTopUp(Request $request, TopUp $topUp)
    {
        // Validasi hanya bisa dilakukan jika status sudah success
        if ($topUp->payment_status !== 'success') {
            return response()->json([
                'success' => false,
                'message' => 'Top up ini belum divalidasi atau tidak dapat diunvalidasi.',
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Cari mutation yang terkait dengan top up ini
            $mutation = Mutation::where('user_id', $topUp->user_id)
                ->where('type', 'credit')
                ->where('description', 'like', '%Transaction ID: ' . $topUp->transaction_id . '%')
                ->first();

            if (!$mutation) {
                // Jika mutation tidak ditemukan, tetap kurangi saldo berdasarkan amount top up
                $user = User::lockForUpdate()->findOrFail($topUp->user_id);

                if ($user->saldo < $topUp->amount) {
                    throw new \Exception('Saldo user tidak cukup untuk melakukan unvalidasi.');
                }

                $previous_balance = $user->saldo;
                $new_balance = $previous_balance - $topUp->amount;

                $user->update(['saldo' => $new_balance]);
            } else {
                // Jika mutation ditemukan, hapus mutation dan kurangi saldo
                $user = User::lockForUpdate()->findOrFail($topUp->user_id);

                // Cek apakah saldo cukup
                if ($user->saldo < $mutation->amount) {
                    throw new \Exception('Saldo user tidak cukup untuk melakukan unvalidasi.');
                }

                // Kurangi saldo sebesar amount mutation
                $previous_balance = $user->saldo;
                $new_balance = $previous_balance - $mutation->amount;

                $user->update(['saldo' => $new_balance]);

                // Hapus mutation
                $mutation->delete();
            }

            // Update status top up kembali ke pending
            $topUp->update([
                'payment_status' => 'pending',
                'processed_by' => null,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Top up berhasil diunvalidasi. Saldo user telah dikurangi dan mutation dihapus.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses unvalidasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function laporan(Request $request)
    {
        // Cek apakah ada filter yang dipilih
        $hasFilter = $request->filled('status')
            || $request->filled('user_id')
            || $request->filled('method_payment_id')
            || ($request->filled('filter_type') && (
                ($request->get('filter_type') === 'date_range' && $request->filled('start_date') && $request->filled('end_date'))
                || ($request->get('filter_type') === 'month' && $request->filled('month'))
                || ($request->get('filter_type') === 'year' && $request->filled('year'))
            ));

        // Jika tidak ada filter, return data kosong
        if (!$hasFilter) {
            $topUps = TopUp::whereRaw('1 = 0')->paginate(15); // Query kosong
            $stats = [
                'total_transaksi' => 0,
                'total_nominal_success' => 0,
                'total_pending' => 0,
                'total_expired' => 0,
            ];
            $users = User::select('id', 'name')->get();
            $methodPayments = MethodPayment::select('id', 'bank', 'owner_name')->get();

            return view('admin.top_up.laporan', compact('topUps', 'stats', 'users', 'methodPayments'));
        }

        // Jika ada filter, lanjutkan dengan query
        $query = TopUp::with(['user', 'methodPayment', 'processedBy']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter berdasarkan jenis filter yang dipilih
        $filterType = $request->get('filter_type');

        if ($filterType === 'date_range' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->byDateRange($startDate, $endDate);
        } elseif ($filterType === 'month' && $request->filled('month')) {
            $year = $request->filled('year') ? $request->year : date('Y');
            $query->byMonth($year, $request->month);
        } elseif ($filterType === 'year' && $request->filled('year')) {
            $query->byYear($request->year);
        }

        // Filter berdasarkan user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan method payment
        if ($request->filled('method_payment_id')) {
            $query->where('method_payment_id', $request->method_payment_id);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $topUps = $query->paginate(15);

        // Statistik berdasarkan filter yang sama
        $statsQuery = TopUp::query();

        // Apply same filters to stats query
        if ($request->filled('status')) {
            $statsQuery->byStatus($request->status);
        }

        if ($filterType === 'date_range' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $statsQuery->byDateRange($startDate, $endDate);
        } elseif ($filterType === 'month' && $request->filled('month')) {
            $year = $request->filled('year') ? $request->year : date('Y');
            $statsQuery->byMonth($year, $request->month);
        } elseif ($filterType === 'year' && $request->filled('year')) {
            $statsQuery->byYear($request->year);
        }

        if ($request->filled('user_id')) {
            $statsQuery->where('user_id', $request->user_id);
        }

        if ($request->filled('method_payment_id')) {
            $statsQuery->where('method_payment_id', $request->method_payment_id);
        }

        // Calculate statistics
        $stats = [
            'total_transaksi' => $statsQuery->count(),
            'total_nominal_success' => (clone $statsQuery)->byStatus('success')->sum('amount'),
            'total_pending' => (clone $statsQuery)->byStatus('pending')->count(),
            'total_expired' => (clone $statsQuery)->byStatus('expired')->count(),
        ];

        // Data untuk filter
        $users = User::select('id', 'name')->get();
        $methodPayments = MethodPayment::select('id', 'bank', 'owner_name')->get();

        return view('admin.top_up.laporan', compact('topUps', 'stats', 'users', 'methodPayments'));
    }

    /**
     * Helper method untuk mendapatkan query dengan filter yang sama
     */
    private function getFilteredQuery(Request $request)
    {
        $query = TopUp::with(['user', 'methodPayment', 'processedBy']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter berdasarkan jenis filter yang dipilih
        $filterType = $request->get('filter_type');

        if ($filterType === 'date_range' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->byDateRange($startDate, $endDate);
        } elseif ($filterType === 'month' && $request->filled('month')) {
            $year = $request->filled('year') ? $request->year : date('Y');
            $query->byMonth($year, $request->month);
        } elseif ($filterType === 'year' && $request->filled('year')) {
            $query->byYear($request->year);
        }

        // Filter berdasarkan user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan method payment
        if ($request->filled('method_payment_id')) {
            $query->where('method_payment_id', $request->method_payment_id);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        return $query;
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel(Request $request)
    {
        // Cek apakah ada filter
        $hasFilter = $request->filled('status')
            || $request->filled('user_id')
            || $request->filled('method_payment_id')
            || ($request->filled('filter_type') && (
                ($request->get('filter_type') === 'date_range' && $request->filled('start_date') && $request->filled('end_date'))
                || ($request->get('filter_type') === 'month' && $request->filled('month'))
                || ($request->get('filter_type') === 'year' && $request->filled('year'))
            ));

        if (!$hasFilter) {
            return redirect()->route('top-up.laporan')
                ->with('error', 'Silakan pilih filter terlebih dahulu sebelum melakukan export.');
        }

        $query = $this->getFilteredQuery($request);
        $topUps = $query->get();

        $filename = 'Laporan_Top_Up_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new TopUpExport($topUps), $filename);
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        // Cek apakah ada filter
        $hasFilter = $request->filled('status')
            || $request->filled('user_id')
            || $request->filled('method_payment_id')
            || ($request->filled('filter_type') && (
                ($request->get('filter_type') === 'date_range' && $request->filled('start_date') && $request->filled('end_date'))
                || ($request->get('filter_type') === 'month' && $request->filled('month'))
                || ($request->get('filter_type') === 'year' && $request->filled('year'))
            ));

        if (!$hasFilter) {
            return redirect()->route('top-up.laporan')
                ->with('error', 'Silakan pilih filter terlebih dahulu sebelum melakukan export.');
        }

        $query = $this->getFilteredQuery($request);
        $topUps = $query->get();

        // Calculate statistics
        $statsQuery = TopUp::query();
        $filterType = $request->get('filter_type');

        if ($request->filled('status')) {
            $statsQuery->byStatus($request->status);
        }

        if ($filterType === 'date_range' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $statsQuery->byDateRange($startDate, $endDate);
        } elseif ($filterType === 'month' && $request->filled('month')) {
            $year = $request->filled('year') ? $request->year : date('Y');
            $statsQuery->byMonth($year, $request->month);
        } elseif ($filterType === 'year' && $request->filled('year')) {
            $statsQuery->byYear($request->year);
        }

        if ($request->filled('user_id')) {
            $statsQuery->where('user_id', $request->user_id);
        }

        if ($request->filled('method_payment_id')) {
            $statsQuery->where('method_payment_id', $request->method_payment_id);
        }

        $stats = [
            'total_transaksi' => $statsQuery->count(),
            'total_nominal_success' => (clone $statsQuery)->byStatus('success')->sum('amount'),
            'total_pending' => (clone $statsQuery)->byStatus('pending')->count(),
            'total_expired' => (clone $statsQuery)->byStatus('expired')->count(),
        ];

        // Generate filter info
        $filterInfo = [];
        if ($request->filled('status')) {
            $filterInfo['Status'] = ucfirst($request->status);
        }
        if ($request->filled('user_id')) {
            $user = User::find($request->user_id);
            $filterInfo['User'] = $user ? $user->name : '-';
        }
        if ($filterType === 'date_range' && $request->filled('start_date') && $request->filled('end_date')) {
            $filterInfo['Periode'] = Carbon::parse($request->start_date)->format('d/m/Y') . ' - ' . Carbon::parse($request->end_date)->format('d/m/Y');
        } elseif ($filterType === 'month' && $request->filled('month')) {
            $year = $request->filled('year') ? $request->year : date('Y');
            $monthName = date('F', mktime(0, 0, 0, $request->month, 1));
            $filterInfo['Periode'] = $monthName . ' ' . $year;
        } elseif ($filterType === 'year' && $request->filled('year')) {
            $filterInfo['Periode'] = $request->year;
        }

        $filename = 'Laporan_Top_Up_' . date('Y-m-d_His') . '.pdf';

        // Return view that can be printed as PDF
        // User can use browser's print to PDF feature
        // Or install barryvdh/laravel-dompdf for automatic PDF generation
        return view('admin.top_up.export-pdf', compact('topUps', 'stats', 'filterInfo'))
            ->with('filename', $filename);
    }
}
