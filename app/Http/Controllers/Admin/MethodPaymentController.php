<?php

namespace App\Http\Controllers\Admin;

use App\Models\MethodPayment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class MethodPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $methodPayments = MethodPayment::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.method_payment.index', compact('methodPayments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.method_payment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'tax' => 'required|numeric|min:0',
            'fee' => 'required|numeric|min:0',
            'kode_unik' => 'nullable|string|max:255',
            'no_rekening' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('method_payment_logos', 'public');
            $data['logo'] = $logoPath;
        }

        // Handle config JSON
        // if ($request->has('config')) {
        //     $data['config'] = json_decode($request->config, true);
        // }

        MethodPayment::create($data);

        return redirect()->route('method-payment.index')
            ->with('title', 'Berhasil')
            ->with('text', 'Method Payment berhasil ditambahkan.')
            ->with('icon', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(MethodPayment $methodPayment)
    {
        return view('admin.method_payment.show', compact('methodPayment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MethodPayment $methodPayment)
    {
        return view('admin.method_payment.edit', compact('methodPayment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MethodPayment $methodPayment)
    {
        $request->validate([
            'bank' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'tax' => 'required|numeric|min:0',
            'fee' => 'required|numeric|min:0',
            'kode_unik' => 'nullable|string|max:255',
            'no_rekening' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($methodPayment->logo) {
                Storage::disk('public')->delete($methodPayment->logo);
            }
            $logoPath = $request->file('logo')->store('method_payment_logos', 'public');
            $data['logo'] = $logoPath;
        }

        // Handle config JSON
        if ($request->has('config')) {
            $data['config'] = json_decode($request->config, true);
        }

        $methodPayment->update($data);

        return redirect()->route('method-payment.index')
            ->with('title', 'Berhasil')
            ->with('text', 'Method Payment berhasil diperbarui.')
            ->with('icon', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MethodPayment $methodPayment)
    {
        // Delete logo if exists
        if ($methodPayment->logo) {
            Storage::disk('public')->delete($methodPayment->logo);
        }

        $methodPayment->delete();

        return redirect()->route('method-payment.index')
            ->with('success', 'Method Payment berhasil dihapus.');
    }
}
