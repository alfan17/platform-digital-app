@extends('user.layouts.mobile')

@section('title', 'Top Up')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white px-4 py-3 shadow-sm">
            <form method="GET" action="{{ route('user.topup.index') }}" class="flex items-center justify-between">
                <div class="flex items-center flex-1 mr-3">
                    <svg class="w-5 h-5 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Top Up"
                        class="flex-1 text-sm bg-gray-50 border-0 focus:ring-0 focus:outline-none">
                </div>
                <a href="{{ route('user.topup.create') }}"
                    class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-2 mr-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </a>
            </form>
        </div>

        <!-- Filter Buttons -->
        <div class="bg-white px-4 py-3 border-t border-gray-100">
            <form method="GET" action="{{ route('user.topup.index') }}" id="filterForm">
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <select name="status" id="statusFilter"
                    class="w-full border border-blue-500 bg-gray-50 rounded-lg px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Semua
                        Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </form>
        </div>

        <!-- Top Up List -->
        <div class="px-4 py-4 space-y-3">
            @forelse ($topUps as $topUp)
                @php
                    // Tentukan warna badge berdasarkan status
                    $statusColor = match ($topUp->payment_status) {
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'success' => 'bg-green-100 text-green-800',
                        'expired' => 'bg-red-100 text-red-800',
                        default => 'bg-gray-100 text-gray-800',
                    };

                    // Tentukan text status
                    $statusText = match ($topUp->payment_status) {
                        'pending' => 'PENDING',
                        'success' => 'SUCCESS',
                        'expired' => 'EXPIRED',
                        default => 'UNKNOWN',
                    };

                    // Tentukan warna icon berdasarkan status
                    $iconColor = match ($topUp->payment_status) {
                        'pending' => 'bg-yellow-100 text-yellow-600',
                        'success' => 'bg-green-100 text-green-600',
                        'expired' => 'bg-red-100 text-red-600',
                        default => 'bg-gray-100 text-gray-600',
                    };

                    // Tentukan warna badge bank
                    $bankColors = [
                        'BNI' => 'bg-orange-100 text-orange-600',
                        'BRI' => 'bg-blue-100 text-blue-600',
                        'BCA' => 'bg-red-100 text-red-600',
                        'Mandiri' => 'bg-green-100 text-green-600',
                        'mandiri' => 'bg-green-100 text-green-600',
                    ];
                    $bankName = $topUp->methodPayment->bank ?? ($topUp->methodPayment->bank ?? 'Bank');
                    $bankColor =
                        $bankColors[$bankName] ?? ($bankColors[substr($bankName, 0, 3)] ?? 'bg-blue-100 text-blue-600');
                @endphp
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-start">
                            <div class="{{ $iconColor }} rounded-lg p-2 mr-3">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Top Up</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $topUp->created_at->locale('id')->translatedFormat('l, d M Y H.i') }}
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColor }}">
                            {{ $statusText }}
                        </span>
                    </div>

                    <hr class="text-gray-200">


                    <div class="my-3">
                        <div class="flex items-center mb-2">
                            <div class="{{ $bankColor }} rounded-lg px-3 py-1.5 mr-2">
                                <span class="text-xs font-bold">{{ $bankName }}</span>
                            </div>
                            <span class="text-xs text-gray-600 flex-1">{{ $topUp->transaction_id }}</span>
                            <button class="text-blue-600" onclick="copyToClipboard('{{ $topUp->transaction_id }}')">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="text-xs text-gray-500">Total Top Up</p>
                        <p class="text-base font-bold text-gray-900 mt-0.5">
                            Rp {{ number_format($topUp->total_amount ?? $topUp->amount, 0, ',', '.') }}
                        </p>
                        @if ($topUp->expired_at && $topUp->payment_status == 'pending')
                            <p class="text-xs {{ $topUp->expired_at->isPast() ? 'text-red-500' : 'text-gray-500' }} mt-1">
                                Expired: {{ $topUp->expired_at->format('d/m/Y H:i') }}
                            </p>
                        @endif
                    </div>

                    @if ($topUp->payment_status == 'pending' && $topUp->expired_at && !$topUp->expired_at->isPast())
                        <a href="{{ route('user.topup.payment', $topUp->id) }}"
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-2 rounded-lg text-center text-sm transition duration-200 block">
                            Bayar
                        </a>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    <p class="text-gray-500 text-sm">Tidak ada data top up</p>
                    <a href="{{ route('user.topup.create') }}"
                        class="inline-block mt-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold px-6 py-2 rounded-lg">
                        Buat Top Up Baru
                    </a>
                </div>
            @endforelse

            <!-- Pagination -->
            @if ($topUps->hasPages())
                <div class="mt-4">
                    {{ $topUps->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Auto submit filter form ketika status berubah
        document.getElementById('statusFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        // Copy to clipboard function
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Bisa tambahkan toast notification di sini

                showAlert('Success', 'Transaction ID berhasil disalin: ' + text, 'success');
            }, function(err) {
                showAlert('Error', 'Gagal menyalin: ' + err, 'error');
            });
        }
    </script>
@endpush
