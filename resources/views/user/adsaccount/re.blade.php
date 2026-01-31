@extends('user.layouts.mobile')

@section('title', 'Ads Account')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white px-4 py-4 shadow-sm sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('user.home') }}" class="mr-3">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                    <h1 class="text-lg font-bold text-gray-900">Ads Account</h1>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="px-4 py-6">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Category Filter (Horizontal Scrollable) -->
            <div class="mb-4">
                <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide" id="category-filter">
                    <button type="button" data-category="all"
                        class="category-btn flex-shrink-0 px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200 bg-blue-600 text-white shadow-md">
                        Semua
                    </button>
                    <button type="button" data-category="bm_id"
                        class="category-btn flex-shrink-0 px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                        BM ID
                    </button>
                    <button type="button" data-category="ads_account"
                        class="category-btn flex-shrink-0 px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                        Ads Account
                    </button>
                    <button type="button" data-category="pending_account"
                        class="category-btn flex-shrink-0 px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                        Pending Account
                    </button>
                </div>
            </div>

            <!-- Contoh Content Berdasarkan Kategori -->
            @if (count($adsAccounts) > 0)
                @php
                    // Mengelompokkan data berdasarkan status
                    $groupedByStatus = [
                        'review' => [],
                        'rejected' => [],
                        'approve' => [],
                        'belum_upload' => [],
                    ];

                    foreach ($adsAccounts as $account) {
                        $status = $account['screening_status'] ?? '';
                        if ($status === 'review') {
                            $groupedByStatus['review'][] = $account;
                        } elseif ($status === 'rejected') {
                            $groupedByStatus['rejected'][] = $account;
                        } elseif ($status === 'approve') {
                            $groupedByStatus['approve'][] = $account;
                        } else {
                            $groupedByStatus['belum_upload'][] = $account;
                        }
                    }

                    // Filter pending accounts
                    $pendingAccounts = array_filter($adsAccounts, function ($account) {
                        return ($account['pending_ads'] ?? 0) > 0;
                    });
                @endphp

                <!-- Contoh Content: Semua -->
                <div class="category-example-content mb-4 hidden" data-target="all">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-blue-900 mb-1">Semua Ads Account</h3>
                                <p class="text-xs text-blue-700 mb-2">Menampilkan semua {{ count($adsAccounts) }} ads
                                    account yang Anda miliki, dikelompokkan berdasarkan status screening.</p>
                                <div class="mt-2 bg-white rounded p-3 border border-blue-100">
                                    <div class="space-y-3">
                                        <!-- Statistik per Status -->
                                        <div class="grid grid-cols-2 gap-2 mb-3">
                                            @if (count($groupedByStatus['review']) > 0)
                                                <div class="bg-gray-50 rounded p-2">
                                                    <div class="text-xs text-yellow-600 font-semibold">REVIEW</div>
                                                    <div class="text-xs font-bold text-gray-900">
                                                        {{ count($groupedByStatus['review']) }} Account</div>
                                                </div>
                                            @endif
                                            @if (count($groupedByStatus['rejected']) > 0)
                                                <div class="bg-gray-50 rounded p-2">
                                                    <div class="text-xs text-red-600 font-semibold">DITOLAK</div>
                                                    <div class="text-xs font-bold text-gray-900">
                                                        {{ count($groupedByStatus['rejected']) }} Account</div>
                                                </div>
                                            @endif
                                            @if (count($groupedByStatus['approve']) > 0)
                                                <div class="bg-gray-50 rounded p-2">
                                                    <div class="text-xs text-green-600 font-semibold">DISETUJUI</div>
                                                    <div class="text-xs font-bold text-gray-900">
                                                        {{ count($groupedByStatus['approve']) }} Account</div>
                                                </div>
                                            @endif
                                            @if (count($groupedByStatus['belum_upload']) > 0)
                                                <div class="bg-gray-50 rounded p-2">
                                                    <div class="text-xs text-gray-600 font-semibold">BELUM UPLOAD</div>
                                                    <div class="text-xs font-bold text-gray-900">
                                                        {{ count($groupedByStatus['belum_upload']) }} Account</div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Contoh Data per Status -->
                                        @foreach ($groupedByStatus as $status => $accounts)
                                            @if (count($accounts) > 0)
                                                @php
                                                    $exampleAccount = $accounts[0];
                                                    $statusLabels = [
                                                        'review' => ['label' => 'REVIEW', 'color' => 'text-yellow-600'],
                                                        'rejected' => ['label' => 'DITOLAK', 'color' => 'text-red-600'],
                                                        'approve' => [
                                                            'label' => 'DISETUJUI',
                                                            'color' => 'text-green-600',
                                                        ],
                                                        'belum_upload' => [
                                                            'label' => 'BELUM UPLOAD',
                                                            'color' => 'text-gray-600',
                                                        ],
                                                    ];
                                                    $statusInfo =
                                                        $statusLabels[$status] ?? $statusLabels['belum_upload'];
                                                @endphp
                                                <div class="border-t border-gray-200 pt-2">
                                                    <div class="text-xs font-semibold {{ $statusInfo['color'] }} mb-2">
                                                        Contoh {{ $statusInfo['label'] }}:</div>
                                                    <div class="space-y-1.5 text-xs">
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Invoice:</span>
                                                            <span
                                                                class="font-semibold text-gray-900">{{ $exampleAccount['invoice_number'] }}</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">BM ID:</span>
                                                            <span
                                                                class="font-semibold text-gray-900">{{ $exampleAccount['bm_id'] }}</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Ads Account:</span>
                                                            <span
                                                                class="font-semibold text-gray-900">{{ $exampleAccount['ads_account'] }}</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Pending Ads:</span>
                                                            <span
                                                                class="font-semibold {{ ($exampleAccount['pending_ads'] ?? 0) > 0 ? 'text-orange-600' : 'text-green-600' }}">{{ $exampleAccount['pending_ads'] ?? 0 }}
                                                                / {{ $exampleAccount['quantity'] ?? 0 }}</span>
                                                        </div>
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Durasi:</span>
                                                            <span
                                                                class="font-semibold text-gray-900">{{ $exampleAccount['duration'] ?? 0 }}
                                                                Bulan</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contoh Content: BM ID -->
                <div class="category-example-content mb-4 hidden" data-target="bm_id">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-blue-900 mb-1">Filter BM ID</h3>
                                <p class="text-xs text-blue-700 mb-2">Menampilkan {{ count($adsAccounts) }} ads account
                                    yang diurutkan berdasarkan BM ID secara ascending.</p>
                                <div class="mt-2 bg-white rounded p-3 border border-blue-100">
                                    <div class="space-y-3">
                                        @php
                                            $sortedByBmId = collect($adsAccounts)->sortBy('bm_id')->values()->all();
                                            $firstBmId = $sortedByBmId[0] ?? null;
                                        @endphp
                                        @if ($firstBmId)
                                            <div class="border-t border-gray-200 pt-2">
                                                <div class="text-xs font-semibold text-blue-600 mb-2">Contoh Data (BM ID
                                                    Terkecil):</div>
                                                <div class="space-y-1.5 text-xs">
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">BM ID:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstBmId['bm_id'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Invoice:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstBmId['invoice_number'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Ads Account:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstBmId['ads_account'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contoh Content: Ads Account -->
                <div class="category-example-content mb-4 hidden" data-target="ads_account">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-blue-900 mb-1">Filter Ads Account</h3>
                                <p class="text-xs text-blue-700 mb-2">Menampilkan {{ count($adsAccounts) }} ads account
                                    yang aktif dan tersedia.</p>
                                <div class="mt-2 bg-white rounded p-3 border border-blue-100">
                                    <div class="space-y-3">
                                        @if (count($adsAccounts) > 0)
                                            @php $firstAccount = $adsAccounts[0]; @endphp
                                            <div class="border-t border-gray-200 pt-2">
                                                <div class="text-xs font-semibold text-blue-600 mb-2">Contoh Ads Account:
                                                </div>
                                                <div class="space-y-1.5 text-xs">
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Ads Account:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstAccount['ads_account'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">BM ID:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstAccount['bm_id'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Invoice:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstAccount['invoice_number'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contoh Content: Pending Account -->
                <div class="category-example-content mb-4 hidden" data-target="pending_account">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-blue-900 mb-1">Filter Pending Account</h3>
                                <p class="text-xs text-blue-700 mb-2">Menampilkan {{ count($pendingAccounts) }} ads
                                    account yang masih memiliki pending ads (belum selesai).</p>
                                <div class="mt-2 bg-white rounded p-3 border border-blue-100">
                                    <div class="space-y-3">
                                        @if (count($pendingAccounts) > 0)
                                            @php $firstPending = reset($pendingAccounts); @endphp
                                            <div class="border-t border-gray-200 pt-2">
                                                <div class="text-xs font-semibold text-orange-600 mb-2">Contoh Pending
                                                    Account:</div>
                                                <div class="space-y-1.5 text-xs">
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Invoice:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstPending['invoice_number'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">BM ID:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstPending['bm_id'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Pending Ads:</span>
                                                        <span
                                                            class="font-semibold text-orange-600">{{ $firstPending['pending_ads'] }}
                                                            / {{ $firstPending['quantity'] }}</span>
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Ads Account:</span>
                                                        <span
                                                            class="font-semibold text-gray-900">{{ $firstPending['ads_account'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <p class="text-xs text-gray-500">Tidak ada account dengan pending ads</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- @if (count($adsAccounts) > 0)
                <div class="space-y-4" id="ads-accounts-container">
                    @foreach ($adsAccounts as $account)
                        <div class="ads-account-card bg-white rounded-lg shadow-sm p-4"
                            data-bm-id="{{ $account['bm_id'] }}"
                            data-ads-account="{{ strtolower($account['ads_account']) }}"
                            data-pending-ads="{{ $account['pending_ads'] }}"
                            data-screening-status="{{ $account['screening_status'] ?? '' }}"
                            data-invoice="{{ $account['invoice_number'] }}" data-quantity="{{ $account['quantity'] }}"
                            data-duration="{{ $account['duration'] }}">
                            <!-- Header Card -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <p class="text-xs text-gray-500 mb-1">Invoice: {{ $account['invoice_number'] }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($account['created_at'])->locale('id')->translatedFormat('d F Y') }}
                                    </p>
                                </div>
                                @php
                                    $statusMap = [
                                        'review' => ['label' => 'REVIEW', 'class' => 'bg-yellow-500'],
                                        'rejected' => ['label' => 'DITOLAK', 'class' => 'bg-red-500'],
                                        'approve' => ['label' => 'DISETUJUI', 'class' => 'bg-green-500'],
                                    ];
                                    $screeningStatus = $account['screening_status'];
                                    $map =
                                        $screeningStatus && isset($statusMap[$screeningStatus])
                                            ? $statusMap[$screeningStatus]
                                            : ['label' => 'BELUM UPLOAD', 'class' => 'bg-gray-500'];
                                @endphp
                                <span
                                    class="inline-flex px-2 py-0.5 text-[10px] font-semibold rounded-full text-white {{ $map['class'] }}">
                                    {{ $map['label'] }}
                                </span>
                            </div>

                            <!-- Data Table -->
                            <div class="space-y-3 mb-4">
                                <!-- Ads Account -->
                                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Ads Account</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $account['ads_account'] }}</span>
                                </div>

                                <!-- BM ID -->
                                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">BM ID</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $account['bm_id'] }}</span>
                                </div>



                                <!-- Pending Ads -->
                                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Pending Ads</span>
                                    <span
                                        class="text-sm font-semibold {{ $account['pending_ads'] > 0 ? 'text-orange-600' : 'text-green-600' }}">
                                        {{ $account['pending_ads'] }} / {{ $account['quantity'] }}
                                    </span>
                                </div>

                                <!-- Info Tambahan -->
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-sm font-medium text-gray-600">Durasi</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $account['duration'] }}
                                        Bulan</span>
                                </div>
                            </div>

                            <!-- Tombol Upload Screening -->
                            <div class="mt-4">
                                @if ($account['screening_status'] === 'rejected' || !$account['screening'])
                                    <a href="{{ route('user.adsaccount.upload', $account['order_id']) }}"
                                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                            </path>
                                        </svg>
                                        {{ $account['screening_status'] === 'rejected' ? 'Upload Ulang Screening' : 'Upload Screening' }}
                                    </a>
                                @elseif($account['screening_status'] === 'review')
                                    <button disabled
                                        class="w-full bg-gray-300 text-gray-600 font-semibold py-3 px-4 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Sedang Direview
                                    </button>
                                @elseif($account['screening_status'] === 'approve')
                                    <button disabled
                                        class="w-full bg-green-100 text-green-700 font-semibold py-3 px-4 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Screening Disetujui
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                        </path>
                    </svg>
                    <p class="text-gray-600 font-medium mb-2">Belum ada Ads Account</p>
                    <p class="text-sm text-gray-500">Silakan lakukan pembelian Ads Account terlebih dahulu</p>
                    <a href="{{ route('user.buyads.index') }}"
                        class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                        Beli Ads Account
                    </a>
                </div>
            @endif --}}
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Hide scrollbar for Chrome, Safari and Opera */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .scrollbar-hide {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        /* Smooth scrolling */
        #category-filter {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.category-btn');
            const adsAccountCards = document.querySelectorAll('.ads-account-card');
            let activeCategory = 'all';

            // Fungsi untuk menampilkan contoh content berdasarkan kategori
            function showCategoryExample(category) {
                // Sembunyikan semua contoh content
                const exampleContents = document.querySelectorAll('.category-example-content');
                exampleContents.forEach(content => {
                    content.classList.add('hidden');
                });

                // Tampilkan contoh content yang sesuai dengan kategori
                const targetContent = document.querySelector(
                    `.category-example-content[data-target="${category}"]`);
                if (targetContent) {
                    targetContent.classList.remove('hidden');
                }
            }

            // Initialize: Hide all cards first, then show based on active category
            function filterByCategory(category) {
                activeCategory = category;

                // Update button styles
                categoryButtons.forEach(btn => {
                    const btnCategory = btn.getAttribute('data-category');
                    if (btnCategory === category) {
                        btn.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                        btn.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                    } else {
                        btn.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                        btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                    }
                });

                const container = document.getElementById('ads-accounts-container');
                let visibleCards = [];

                // Filter and collect visible cards
                adsAccountCards.forEach(card => {
                    let shouldShow = false;

                    if (category === 'all') {
                        shouldShow = true;
                    } else if (category === 'bm_id') {
                        // Show all, will be sorted by BM ID
                        shouldShow = true;
                    } else if (category === 'ads_account') {
                        // Show all ads accounts
                        shouldShow = true;
                    } else if (category === 'pending_account') {
                        // Show only accounts with pending ads > 0
                        const pendingAds = parseInt(card.getAttribute('data-pending-ads')) || 0;
                        shouldShow = pendingAds > 0;
                    }

                    if (shouldShow) {
                        card.style.display = 'block';
                        visibleCards.push(card);
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Sort cards if needed
                if (category === 'bm_id') {
                    // Sort by BM ID (ascending)
                    visibleCards.sort((a, b) => {
                        const bmIdA = a.getAttribute('data-bm-id');
                        const bmIdB = b.getAttribute('data-bm-id');
                        return bmIdA.localeCompare(bmIdB);
                    });

                    // Re-append sorted cards
                    visibleCards.forEach(card => {
                        container.appendChild(card);
                    });
                } else if (category === 'all') {
                    // Restore original order for 'all' category
                    // Get all cards in original order
                    const allCards = Array.from(container.querySelectorAll('.ads-account-card'));
                    allCards.forEach(card => {
                        container.appendChild(card);
                    });
                }

                // Show empty message if no cards visible
                let emptyMsg = document.getElementById('empty-filter-message');

                if (visibleCards.length === 0) {
                    if (!emptyMsg) {
                        emptyMsg = document.createElement('div');
                        emptyMsg.id = 'empty-filter-message';
                        emptyMsg.className = 'bg-white rounded-lg shadow-sm p-8 text-center';
                        emptyMsg.innerHTML = `
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-600 font-medium mb-2">Tidak ada data untuk kategori ini</p>
                        `;
                        container.appendChild(emptyMsg);
                    }
                } else {
                    if (emptyMsg) {
                        emptyMsg.remove();
                    }
                }

                // Tampilkan contoh content untuk kategori yang dipilih setelah filter selesai
                showCategoryExample(category);
            }

            // Add click event listeners to category buttons
            categoryButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    filterByCategory(category);
                });
            });

            // Initialize with 'all' category
            filterByCategory('all');
        });
    </script>
@endpush
