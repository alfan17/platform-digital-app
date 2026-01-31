@extends('user.layouts.mobile')

@section('title', 'Transaction')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white px-4 py-3 shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" placeholder="Cari ID Transaksi"
                    class="flex-1 text-sm bg-gray-50 border-0 focus:ring-0 focus:outline-none">
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="bg-white px-4 py-3 border-t border-gray-100">
            <div class="flex space-x-3">
                {{-- <button class="flex-1 bg-gray-50 rounded-lg px-4 py-2 text-sm text-gray-700 flex items-center justify-between">
                <span>Semua Tipe Order</span>
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button> --}}
                <select id="statusFilter" class="flex-1 bg-gray-50 rounded-lg px-4 py-2 text-sm text-gray-700">
                    <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>
                        Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
        </div>

        <!-- Transaction List -->
        <div class="px-4 py-4 space-y-3">
            @forelse($orders as $order)
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-start">
                            <div class="bg-blue-100 rounded-lg p-2 mr-3">
                                {{-- <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M18.5 3.5c-.5-.5-1.3-.5-1.8 0L15 5.4l-1.7-1.7c-.5-.5-1.3-.5-1.8 0-.5.5-.5 1.3 0 1.8l1.7 1.7-1.7 1.7c-.5.5-.5 1.3 0 1.8s1.3.5 1.8 0l1.7-1.7 1.7 1.7c.5.5 1.3.5 1.8 0s.5-1.3 0-1.8L17.4 7l1.7-1.7c.5-.5.5-1.3 0-1.8z">
                                    </path>
                                </svg> --}}

                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-6 text-blue-600">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                </svg>


                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Beli Ads</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $order->created_at->locale('id')->translatedFormat('l, d F Y') }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $order->created_at->locale('id')->translatedFormat('H.i') }}</p>
                            </div>
                        </div>
                        @php
                            $statusMap = [
                                'pending' => ['label' => 'BELUM DIBAYAR', 'class' => 'bg-pink-500'],
                                'paid' => ['label' => 'SUDAH DIBAYAR', 'class' => 'bg-green-500'],
                                'process' => ['label' => 'DIPROSES', 'class' => 'bg-yellow-500'],
                            ];
                            $map = $statusMap[$order->status] ?? [
                                'label' => strtoupper($order->status),
                                'class' => 'bg-gray-500',
                            ];
                        @endphp
                        <span
                            class="inline-flex px-2 py-0.5 text-[10px] font-semibold rounded-full text-white {{ $map['class'] }}">
                            {{ $map['label'] }}
                        </span>
                    </div>

                    <hr class="text-gray-200">

                    <div class="my-3">
                        <div class="flex items-center mb-2">
                            <span class="text-xs text-gray-600">{{ $order->invoice_number }}</span>
                            <button class="ml-2 text-blue-600">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z">
                                    </path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm text-gray-600">Buy {{ $order->total_item }} Ads Accounts</p>
                    </div>

                    @php
                        $total = $order->details->sum('total_price');
                    @endphp
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Total Beli Ads</p>
                            <p class="text-base font-bold text-gray-900 mt-0.5">Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('user.transaction.show', $order) }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-semibold">
                            {{ $order->status === 'pending' ? 'Bayar' : 'Detail' }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center text-sm text-gray-500 py-6">Belum ada transaksi.</div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            var select = document.getElementById('statusFilter');
            if (!select) return;
            select.addEventListener('change', function() {
                var params = new URLSearchParams(window.location.search);
                var val = select.value || '';
                if (val) {
                    params.set('status', val);
                } else {
                    params.delete('status');
                }
                var url = window.location.pathname + (params.toString() ? ('?' + params.toString()) : '');
                window.location.href = url;
            });
        })();
    </script>
@endpush
