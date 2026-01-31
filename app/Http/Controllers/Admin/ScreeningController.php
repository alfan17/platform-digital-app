<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screening;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Screening::with(['order.user']);

        // Search berdasarkan keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('link_fans_page', 'like', "%{$search}%")
                    ->orWhere('link_website', 'like', "%{$search}%")
                    ->orWhere('link_gdrive', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('invoice_number', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $screenings = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $screenings
        ]);
    }

    /**
     * Display the specified resource dengan pengecekan kelengkapan data.
     */
    public function show($id)
    {
        $screening = Screening::with(['order.user', 'order.details'])->findOrFail($id);
        
        // Cek kelengkapan data setiap kolom
        $completeness = $screening->checkCompleteness();

        return response()->json([
            'success' => true,
            'data' => $screening,
            'completeness' => $completeness
        ]);
    }

    /**
     * Update status screening (review, rejected, approve)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:review,rejected,approve',
            'admin_notes' => 'nullable|string'
        ]);

        $screening = Screening::findOrFail($id);
        $screening->status = $request->status;
        
        if ($request->filled('admin_notes')) {
            $screening->admin_notes = $request->admin_notes;
        }
        
        $screening->save();

        return response()->json([
            'success' => true,
            'message' => 'Status screening berhasil diupdate',
            'data' => $screening
        ]);
    }

    /**
     * Cek kelengkapan data setiap kolom untuk screening tertentu
     */
    public function checkCompleteness($id)
    {
        $screening = Screening::with(['order.user'])->findOrFail($id);
        $completeness = $screening->checkCompleteness();

        return response()->json([
            'success' => true,
            'data' => [
                'screening_id' => $screening->id,
                'order_id' => $screening->order_id,
                'invoice_number' => $screening->order->invoice_number ?? null,
                'completeness' => $completeness
            ]
        ]);
    }

    /**
     * Update data screening
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'link_fans_page' => 'nullable|string|max:255',
            'link_website' => 'nullable|string|max:255',
            'link_gdrive' => 'nullable|string|max:255',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
            'foto' => 'nullable|array',
            'foto.*' => 'nullable|string',
            'status' => 'nullable|in:review,rejected,approve',
            'admin_notes' => 'nullable|string'
        ]);

        $screening = Screening::findOrFail($id);
        
        $screening->update($request->only([
            'link_fans_page',
            'link_website',
            'link_gdrive',
            'description',
            'foto',
            'status',
            'admin_notes'
        ]));

        // Cek kelengkapan setelah update
        $completeness = $screening->checkCompleteness();

        return response()->json([
            'success' => true,
            'message' => 'Data screening berhasil diupdate',
            'data' => $screening,
            'completeness' => $completeness
        ]);
    }
}
