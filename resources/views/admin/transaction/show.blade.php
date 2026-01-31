@extends('admin.layouts.app')

@section('title', 'Detail Transaction')
@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Detail Transaction</h1>
            <a href="{{ route('transaction.index') }}"
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
        </div>

        <!-- Order Information -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-2">Invoice: {{ $order->invoice_number }}</h2>
                    <p class="text-sm text-gray-500">
                        Tanggal: {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
                <div>
                    @php
                        $statusBadge = match ($order->status) {
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'paid' => 'bg-green-100 text-green-800',
                            'process' => 'bg-blue-100 text-blue-800',
                            'expired' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                        $statusText = match ($order->status) {
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'process' => 'Process',
                            'expired' => 'Expired',
                            default => 'Unknown',
                        };
                    @endphp
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $statusBadge }}">
                        {{ $statusText }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">User</h3>
                    <p class="text-base font-semibold text-gray-900">{{ $order->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Total Item</h3>
                    <p class="text-base font-semibold text-gray-900">{{ $order->total_item }} item</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Same Duration</h3>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $order->same_duration ? 'Ya' : 'Tidak' }}</p>
                </div>
                @if ($order->expired_at)
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Expired At</h3>
                        <p class="text-base font-semibold text-gray-900">
                            {{ $order->expired_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Details -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Order Details</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Item Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Duration</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Price</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($order->details as $detail)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $detail->item_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $detail->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $detail->duration }} bulan
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($detail->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($detail->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                Grand Total:
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                Rp {{ number_format($order->details->sum('total_price'), 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Screening Information (if exists) -->
        @if ($order->screening)
            <div class="bg-white shadow-md rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Screening Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if ($order->screening->link_fans_page)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Link Fans Page</h4>
                            <a href="{{ $order->screening->link_fans_page }}" target="_blank"
                                class="text-sm text-blue-600 hover:underline">
                                {{ $order->screening->link_fans_page }}
                            </a>
                        </div>
                    @endif
                    @if ($order->screening->link_website)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Link Website</h4>
                            <a href="{{ $order->screening->link_website }}" target="_blank"
                                class="text-sm text-blue-600 hover:underline">
                                {{ $order->screening->link_website }}
                            </a>
                        </div>
                    @endif
                    @if ($order->screening->link_gdrive)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Link Google Drive</h4>
                            <a href="{{ $order->screening->link_gdrive }}" target="_blank"
                                class="text-sm text-blue-600 hover:underline">
                                {{ $order->screening->link_gdrive }}
                            </a>
                        </div>
                    @endif
                    @if ($order->screening->admin_notes)
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Admin Notes</h4>
                            <p class="text-sm text-gray-900">{{ $order->screening->admin_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection

