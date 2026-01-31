@extends('admin.layouts.app')

@section('title', 'Top Up')
@section('content')

    @push('styles')
        <style>
            /* Responsive table styles */
            .responsive-table {
                width: 100%;
                table-layout: fixed;
            }

            .responsive-table th,
            .responsive-table td {
                word-wrap: break-word;
                overflow-wrap: break-word;
            }

            /* Column widths */
            .col-transaction {
                width: 20%;
            }

            .col-user {
                width: 20%;
            }

            .col-amount {
                width: 15%;
            }

            .col-method {
                width: 15%;
            }

            .col-status {
                width: 10%;
            }

            .col-date {
                width: 12%;
            }

            .col-expired {
                width: 12%;
            }

            .col-actions {
                width: 16%;
            }

            /* Mobile responsive */
            @media (max-width: 768px) {
                .col-transaction {
                    width: 25%;
                }

                .col-user {
                    width: 25%;
                }

                .col-amount {
                    width: 20%;
                }

                .col-method {
                    width: 15%;
                }

                .col-status {
                    width: 15%;
                }

                .col-date {
                    width: 0;
                    display: none;
                }

                .col-expired {
                    width: 0;
                    display: none;
                }

                .col-actions {
                    width: 20%;
                }
            }

            @media (max-width: 640px) {
                .col-transaction {
                    width: 30%;
                }

                .col-user {
                    width: 30%;
                }

                .col-amount {
                    width: 25%;
                }

                .col-method {
                    width: 0;
                    display: none;
                }

                .col-status {
                    width: 15%;
                }

                .col-actions {
                    width: 20%;
                }
            }

            /* Filter field transitions */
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

    <div class="max-w-full px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Data Top Up</h1>
            <a href="{{ route('top-up.laporan') }}"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center gap-2">

                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                Laporan Top Up
            </a>
        </div>

        {{-- @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif --}}

        <!-- Statistik Cards -->
        <div class="bg-white shadow-md rounded-lg p-4 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-2">Statistik Top Up</h2>
                    @if (request('stats_year') && request('stats_year') != date('Y'))
                        <p class="text-sm text-gray-600">Data untuk tahun <span
                                class="font-semibold">{{ $stats['year'] }}</span></p>
                    @else
                        <p class="text-sm text-gray-600">Data untuk tahun <span
                                class="font-semibold">{{ $stats['year'] }}</span> (Tahun ini)</p>
                    @endif
                </div>
                <form method="GET" action="{{ route('top-up.index') }}" class="flex items-center gap-2">
                    <div class="flex items-center gap-2">
                        <label for="stats_year" class="text-sm font-medium text-gray-700">Filter Tahun:</label>
                        <select name="stats_year" id="stats_year"
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}"
                                    {{ request('stats_year', $stats['year'] ?? date('Y')) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                        Filter
                    </button>
                    @if (request('stats_year') && request('stats_year') != date('Y'))
                        <a href="{{ route('top-up.index', array_merge(request()->except(['stats_year', 'page']))) }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            Reset
                        </a>
                    @endif
                    <!-- Preserve other query parameters -->
                    @foreach (request()->except(['stats_year', 'page']) as $key => $value)
                        @if (is_array($value))
                            @foreach ($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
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
                        <p class="text-sm font-medium text-gray-500">Total</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['total'] }}</p>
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
                        <p class="text-sm font-medium text-gray-500">Pending</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['pending'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Berhasil</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['success'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Expired</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['expired'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-500">Total Amount</p>
                        <p class="text-lg font-semibold text-gray-900">Rp
                            {{ number_format($stats['total_amount'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>


        <!-- Search Box -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pencarian</h3>
            <form method="GET" action="{{ route('top-up.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Cari berdasarkan Transaction ID, Nama User, Email, Bank, atau Catatan..."
                        class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('top-up.index', request()->except(['search', 'page'])) }}"
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                        Clear
                    </a>
                @endif
                <!-- Preserve stats_year parameter -->
                @if (request('stats_year'))
                    <input type="hidden" name="stats_year" value="{{ request('stats_year') }}">
                @endif
            </form>
            @if (request('search'))
                <div class="mt-3 flex items-center text-sm text-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Menampilkan hasil pencarian untuk: <strong class="ml-1">"{{ request('search') }}"</strong>
                </div>
            @endif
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi</th>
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
                                    <div class="text-xs text-gray-500">{{ $topUp->methodPayment->nama_bank }}</div>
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
                            <td class="px-6 py-4 text-sm font-medium">
                                <div class="flex space-x-2">
                                    <x-action-button route="top-up.show" :routeParams="[$topUp]" />
                                </div>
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
                                            {{ $topUp->methodPayment->bank }} - {{ $topUp->methodPayment->nama_bank }}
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
@endsection

@push('scripts')
    <script>
        function toggleFilterFields() {
            const filterType = document.getElementById('filter_type').value;

            // Hide all filter fields
            document.querySelectorAll('.filter-field').forEach(field => {
                field.style.display = 'none';
            });

            // Clear values of hidden fields
            document.getElementById('start_date').value = '';
            document.getElementById('end_date').value = '';
            document.getElementById('month').value = '';
            document.getElementById('year').value = '';
            // Don't clear month_year as it's used for month filter

            // Show selected filter fields
            if (filterType === 'date_range') {
                document.getElementById('date_range_fields').style.display = 'block';
                document.getElementById('date_range_fields_end').style.display = 'block';
            } else if (filterType === 'month') {
                document.getElementById('month_fields').style.display = 'block';
                // Set default year to current year if not set
                if (!document.getElementById('month_year').value) {
                    document.getElementById('month_year').value = new Date().getFullYear();
                }
            } else if (filterType === 'year') {
                document.getElementById('year_fields').style.display = 'block';
            }
        }

        // Initialize filter fields on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Don't clear values on initial load, just show/hide fields
            const filterType = document.getElementById('filter_type').value;

            // Hide all filter fields first
            document.querySelectorAll('.filter-field').forEach(field => {
                field.style.display = 'none';
            });

            // Show selected filter fields based on current value
            if (filterType === 'date_range') {
                document.getElementById('date_range_fields').style.display = 'block';
                document.getElementById('date_range_fields_end').style.display = 'block';
            } else if (filterType === 'month') {
                document.getElementById('month_fields').style.display = 'block';
            } else if (filterType === 'year') {
                document.getElementById('year_fields').style.display = 'block';
            }
        });
    </script>
@endpush
