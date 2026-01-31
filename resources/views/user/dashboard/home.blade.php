@extends('user.layouts.mobile')

@section('title', 'Home')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-white/10 rounded-full p-2 mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white text-sm font-medium">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                    </div>
                </div>
                <button class="bg-white/10 rounded-full p-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="px-4 mt-4 relative z-10">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="grid grid-cols-3 gap-4">
                    <a href="{{ route('user.topup.index') }}" class="flex flex-col items-center py-2">
                        <div class="bg-blue-100 rounded-lg p-3 mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                            </svg>
                        </div>
                        <span class="text-xs text-gray-700 font-medium">Top Up</span>
                    </a>
                    <a href="#" class="flex flex-col items-center py-2">
                        <div class="bg-blue-100 rounded-lg p-3 mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z" />
                            </svg>
                        </div>
                        <span class="text-xs text-gray-700 font-medium">Add BM</span>
                    </a>
                    <a href="{{ route('user.buyads.index') }}" class="flex flex-col items-center py-2">
                        <div class="bg-blue-100 rounded-lg p-3 mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M7 18c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zM1 2v2h2l3.6 7.59-1.35 2.45c-.15.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                            </svg>
                        </div>
                        <span class="text-xs text-gray-700 font-medium">Buy Ads</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Activity Section -->
        <div class="px-4 mt-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="bg-blue-100 rounded-lg p-2 mr-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Activity</h3>
                </div>
                <button class="text-sm text-gray-500 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span>1/10/2025 - 26/10/2025</span>
                </button>
            </div>

            <!-- Activity Cards Grid -->
            <div class="grid grid-cols-3 gap-3 mb-4">
                <!-- Active Ads -->
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-2xl font-bold text-blue-600 mb-1">{{ $activeAdsCount }}</p>
                    <p class="text-xs text-gray-500">Ads Account</p>
                </div>

                <!-- Low Balance -->
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-2xl font-bold text-blue-600 mb-1">{{ $lowBalanceAds }}</p>
                    <p class="text-xs text-gray-500">Low Balance</p>
                </div>

                <!-- Almost Expired -->
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-2xl font-bold text-blue-600 mb-1">{{ $almostExpiredAds }}</p>
                    <p class="text-xs text-gray-500">Almost Expired</p>
                </div>
            </div>

            <!-- Total Spending -->
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-blue-600 mb-1">Rp {{ number_format($totalSpending ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-gray-500">Total Spending</p>
            </div>
        </div>

        <!-- Insight Section -->
        <div class="px-4 mt-6 mb-6">
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 rounded-lg p-2 mr-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-1-1.732l-4-2.309A2 2 0 013 13.5V8a2 2 0 011.732-1l4-2.309A2 2 0 0111 5.5V10">
                        </path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900">Insight</h3>
            </div>

            <div class="bg-white rounded-lg shadow p-8 text-center">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <p class="text-sm text-gray-500 mb-1">Data Tidak Ditemukan</p>
                <p class="text-xs text-gray-400">Belum ada Insight</p>
            </div>
        </div>
    </div>

    @push('styles')
        {{-- <style>
            /* Custom styling untuk PullToRefresh.js */
            .ptr-element {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                color: white !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
            }

            .ptr-box {
                color: white !important;
            }

            .ptr-spinner,
            .ptr-element .ptr-spinner,
            .ptr-element [class*="spinner"] {
                border: 3px solid rgba(255, 255, 255, 0.3) !important;
                border-top-color: white !important;
                width: 24px !important;
                height: 24px !important;
            }

            .ptr-text,
            .ptr-element .ptr-text,
            .ptr-element [class*="text"],
            .ptr-element [class*="instruction"] {
                color: white !important;
                font-size: 14px !important;
                font-weight: 500 !important;
            }

            /* Pastikan z-index tinggi untuk indicator */
            body.ptr-refreshing .ptr-element {
                z-index: 9999 !important;
            }
        </style> --}}
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/pulltorefreshjs@0.1.22/dist/index.umd.js"></script>
        <script>
            // document.addEventListener('DOMContentLoaded', function() {
            //     if (typeof PullToRefresh !== 'undefined') {
            //         const ptr = PullToRefresh.init({
            //             mainElement: 'body',
            //             triggerElement: '#pull-to-refresh-container',
            //             instructionsPullToRefresh: 'Tarik ke bawah untuk refresh',
            //             instructionsReleaseToRefresh: 'Lepas untuk refresh',
            //             instructionsRefreshing: 'Me-refresh...',
            //             onRefresh: function() {
            //                 return new Promise(function(resolve) {
            //                     // Reload halaman
            //                     setTimeout(function() {
            //                         window.location.reload();
            //                     }, 500);
            //                     // Resolve promise setelah timeout untuk mencegah error
            //                     setTimeout(resolve, 2000);
            //                 });
            //             },
            //             refreshTimeout: 5000,
            //             distThreshold: 60,
            //             distMax: 80,
            //             distReload: 50,
            //             resistanceFunction: function(t) {
            //                 return Math.min(1, t / 2.5);
            //             },
            //             shouldPullToRefresh: function() {
            //                 // Hanya aktif jika scroll di bagian atas halaman
            //                 return window.scrollY === 0 || window.pageYOffset === 0;
            //             }
            //         });

            //         // Custom styling untuk indicator setelah library dimuat
            //         setTimeout(function() {
            //             const ptrElement = document.querySelector('.ptr-element');
            //             if (ptrElement) {
            //                 // Update background sesuai tema
            //                 ptrElement.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
            //                 ptrElement.style.color = 'white';

            //                 // Update spinner styling
            //                 const spinner = ptrElement.querySelector('.ptr-spinner, [class*="spinner"]');
            //                 if (spinner) {
            //                     spinner.style.border = '3px solid rgba(255, 255, 255, 0.3)';
            //                     spinner.style.borderTopColor = 'white';
            //                     spinner.style.width = '24px';
            //                     spinner.style.height = '24px';
            //                 }

            //                 // Update text styling
            //                 const textElements = ptrElement.querySelectorAll(
            //                     '.ptr-text, [class*="text"], [class*="instruction"]');
            //                 textElements.forEach(function(text) {
            //                     text.style.color = 'white';
            //                     text.style.fontSize = '14px';
            //                     text.style.fontWeight = '500';
            //                 });
            //             }
            //         }, 200);
            //     } else {
            //         console.error('PullToRefresh library tidak dimuat. Fallback ke reload sederhana.');
            //         // Fallback: deteksi pull gesture manual jika library gagal
            //         let startY = 0;
            //         let isPulling = false;
            //         const container = document.getElementById('pull-to-refresh-container');

            //         container.addEventListener('touchstart', function(e) {
            //             if (window.scrollY === 0) {
            //                 startY = e.touches[0].clientY;
            //                 isPulling = true;
            //             }
            //         }, {
            //             passive: true
            //         });

            //         container.addEventListener('touchend', function(e) {
            //             if (isPulling && window.scrollY === 0) {
            //                 const endY = e.changedTouches[0].clientY;
            //                 if (endY - startY > 80) {
            //                     window.location.reload();
            //                 }
            //                 isPulling = false;
            //             }
            //         }, {
            //             passive: true
            //         });
            //     }
            // });
        </script>
    @endpush
@endsection
