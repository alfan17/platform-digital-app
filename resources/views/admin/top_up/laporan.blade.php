@extends('admin.layouts.app')

@section('title', 'Laporan Top Up')
@section('content')

    @push('styles')
        <style>
            .filter-field {
                transition: all 0.3s ease-in-out;
            }

            .filter-field[style*="display: none"] {
                opacity: 0;
                transform: translateY(-10px);
            }

            .filter-field[style*="display: block"] {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    @endpush

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Laporan Top Up</h1>
            @php
                $hasFilter =
                    request()->filled('status') ||
                    request()->filled('user_id') ||
                    request()->filled('method_payment_id') ||
                    (request()->filled('filter_type') &&
                        ((request('filter_type') === 'date_range' &&
                            request()->filled('start_date') &&
                            request()->filled('end_date')) ||
                            (request('filter_type') === 'month' && request()->filled('month')) ||
                            (request('filter_type') === 'year' && request()->filled('year'))));
            @endphp
            @if ($hasFilter)
                <div class="flex gap-2">
                    <a href="{{ route('top-up.laporan.export-excel', request()->query()) }}"
                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export Excel
                    </a>
                    <a href="{{ route('top-up.laporan.export-pdf', request()->query()) }}" target="_blank"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                        Export PDF
                    </a>
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Filter Form -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter Data</h3>
            <form method="GET" action="{{ route('top-up.laporan') }}"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Filter Status -->
                {{-- <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Berhasil</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div> --}}

                <!-- Filter User -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User</label>
                    <select name="user_id" id="user_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua User</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Method Payment -->
                {{-- <div>
                    <label for="method_payment_id" class="block text-sm font-medium text-gray-700 mb-2">Method
                        Payment</label>
                    <select name="method_payment_id" id="method_payment_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Method</option>
                        @foreach ($methodPayments as $method)
                            <option value="{{ $method->id }}"
                                {{ request('method_payment_id') == $method->id ? 'selected' : '' }}>
                                {{ $method->bank }} - {{ $method->owner_name }}
                            </option>
                        @endforeach
                    </select>
                </div> --}}

                <!-- Filter Type -->
                <div>
                    <label for="filter_type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Filter</label>
                    <select name="filter_type" id="filter_type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="toggleFilterFields()">
                        <option value="">Pilih Jenis Filter</option>
                        <option value="date_range" {{ request('filter_type') == 'date_range' ? 'selected' : '' }}>Range
                            Tanggal</option>
                        <option value="month" {{ request('filter_type') == 'month' ? 'selected' : '' }}>Bulan</option>
                        <option value="year" {{ request('filter_type') == 'year' ? 'selected' : '' }}>Tahun</option>
                    </select>
                </div>

                <!-- Filter Range Tanggal -->
                <div id="date_range_fields" class="filter-field"
                    style="display: {{ request('filter_type') == 'date_range' ? 'block' : 'none' }};">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div id="date_range_fields_end" class="filter-field"
                    style="display: {{ request('filter_type') == 'date_range' ? 'block' : 'none' }};">
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Filter Bulan -->
                <div id="month_fields" class="filter-field"
                    style="display: {{ request('filter_type') == 'month' ? 'block' : 'none' }};">
                    <div>
                        <label for="month" class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                        <select name="month" id="month"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Bulan</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div id="month_year_fields" class="filter-field"
                    style="display: {{ request('filter_type') == 'month' ? 'block' : 'none' }};">
                    <div>
                        <label for="month_year" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                        <select name="year" id="month_year"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @for ($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}"
                                    {{ request('year', date('Y')) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <!-- Filter Tahun -->
                <div id="year_fields" class="filter-field"
                    style="display: {{ request('filter_type') == 'year' ? 'block' : 'none' }};">
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                        <select name="year" id="year"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Tahun</option>
                            @for ($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <!-- Sorting -->
                {{-- <div>
                    <label for="sort_by" class="block text-sm font-medium text-gray-700 mb-2">Urutkan Berdasarkan</label>
                    <select name="sort_by" id="sort_by"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Tanggal
                            Dibuat</option>
                        <option value="amount" {{ request('sort_by') == 'amount' ? 'selected' : '' }}>Jumlah</option>
                        <option value="payment_status" {{ request('sort_by') == 'payment_status' ? 'selected' : '' }}>
                            Status</option>
                    </select>
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                    <select name="sort_order" id="sort_order"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Terbaru</option>
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div> --}}

                <!-- Button -->
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Filter
                    </button>
                    <a href="{{ route('top-up.laporan') }}"
                        class="flex-1 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Statistik Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Total Transaksi</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['total_transaksi'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Total Nominal Sukses</p>
                        <p class="text-lg font-semibold text-gray-900">Rp
                            {{ number_format($stats['total_nominal_success'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Total Pending</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['total_pending'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Total Expired</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['total_expired'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Data Top Up</h3>
                <p class="text-sm text-gray-600">Total {{ $topUps->total() }} data</p>
            </div>

            <x-responsive-table emptyMessage="Tidak ada data top up." :colspan="8">
                <x-slot name="headers">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Transaction ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Method Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal Dibuat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Expired</th>
                    </tr>
                </x-slot>

                <x-slot name="body">
                    @forelse($topUps as $topUp)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $topUp->transaction_id }}</div>
                                @if ($topUp->admin_notes)
                                    <div class="text-xs text-gray-500 truncate">
                                        {{ Str::limit($topUp->admin_notes, 20) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $topUp->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $topUp->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $topUp->formatted_amount }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($topUp->methodPayment)
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $topUp->methodPayment->bank }}</div>
                                    <div class="text-xs text-gray-500">{{ $topUp->methodPayment->owner_name }}</div>
                                @else
                                    <span class="text-sm text-gray-500">Cash/Offline</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $topUp->status_badge }}">
                                    {{ $topUp->status_text }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $topUp->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $topUp->expired_at ? $topUp->expired_at->format('d/m/Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                Tidak ada data top up.
                            </td>
                        </tr>
                    @endforelse
                </x-slot>

                <x-slot name="mobileBody">
                    @forelse($topUps as $topUp)
                        <div class="p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h3 class="text-sm font-semibold text-gray-900">{{ $topUp->transaction_id }}</h3>
                                    <p class="text-xs text-gray-500 mt-1">{{ $topUp->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $topUp->user->email }}</p>
                                </div>
                                <div>
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $topUp->status_badge }}">
                                        {{ $topUp->status_text }}
                                    </span>
                                </div>
                            </div>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Amount:</span>
                                    <span class="text-gray-900 font-medium">{{ $topUp->formatted_amount }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Method Payment:</span>
                                    <span class="text-gray-900">
                                        @if ($topUp->methodPayment)
                                            {{ $topUp->methodPayment->bank }} - {{ $topUp->methodPayment->owner_name }}
                                        @else
                                            Cash/Offline
                                        @endif
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Tanggal Dibuat:</span>
                                    <span class="text-gray-900">{{ $topUp->created_at->format('d/m/Y') }}</span>
                                </div>
                                @if ($topUp->expired_at)
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Expired:</span>
                                        <span class="text-gray-900">{{ $topUp->expired_at->format('d/m/Y') }}</span>
                                    </div>
                                @endif
                                @if ($topUp->admin_notes)
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Notes:</span>
                                        <span class="text-gray-900">{{ Str::limit($topUp->admin_notes, 30) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex space-x-2 mt-4 pt-4 border-t border-gray-200">
                                <x-action-button route="top-up.show" :routeParams="[$topUp]" :showText="true" :tooltip="false"
                                    class="flex-1 inline-flex items-center justify-center px-3 py-2 text-xs font-medium text-blue-600 bg-blue-50 rounded hover:bg-blue-100 transition-colors" />
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-gray-500">
                            Tidak ada data top up.
                        </div>
                    @endforelse
                </x-slot>
            </x-responsive-table>
        </div>

        @if ($topUps->hasPages())
            <div class="mt-6">
                {{ $topUps->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function toggleFilterFields() {
                const filterType = document.getElementById('filter_type').value;

                // Hide all filter fields
                document.getElementById('date_range_fields').style.display = 'none';
                document.getElementById('date_range_fields_end').style.display = 'none';
                document.getElementById('month_fields').style.display = 'none';
                document.getElementById('month_year_fields').style.display = 'none';
                document.getElementById('year_fields').style.display = 'none';

                // Show selected filter fields
                if (filterType === 'date_range') {
                    document.getElementById('date_range_fields').style.display = 'block';
                    document.getElementById('date_range_fields_end').style.display = 'block';
                } else if (filterType === 'month') {
                    document.getElementById('month_fields').style.display = 'block';
                    document.getElementById('month_year_fields').style.display = 'block';
                } else if (filterType === 'year') {
                    document.getElementById('year_fields').style.display = 'block';
                }
            }
        </script>
    @endpush
@endsection
