@extends('user.layouts.mobile')

@section('title', 'Ads Account')
@section('content')
    <div class="min-h-screen bg-white" x-data="adsAccountFilter()">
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

        <!-- Navigation Tabs (Horizontal Scrollable) -->
        <div class="bg-white border-b border-gray-200 px-4 py-3">
            <div class="flex gap-4 overflow-x-auto scrollbar-hide" style="scrollbar-width: none; -ms-overflow-style: none;">
                <template x-for="tab in tabs" :key="tab.id">
                    <button type="button" @click="activeTab = tab.id"
                        :class="activeTab === tab.id ?
                            'shrink-0 px-4 py-2 text-sm font-medium text-purple-600 bg-purple-50 rounded-lg whitespace-nowrap transition-colors' :
                            'shrink-0 px-4 py-2 text-sm font-medium text-gray-600 whitespace-nowrap transition-colors'">
                        <span x-text="tab.label"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white px-4 py-4">
            <div class="flex items-center gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" x-model="searchTerm" @input="filterItems()" placeholder="Cari Ads Accounts"
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <button type="button" @click="handleAddClick()"
                    class="relative shrink-0 w-11 h-11 bg-purple-600 rounded-full flex items-center justify-center text-white hover:bg-purple-700 transition-colors shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <span
                        class="absolute -top-1 -right-1 w-4 h-4 bg-white rounded-full flex items-center justify-center border border-purple-600">
                        <svg class="w-2.5 h-2.5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </span>
                </button>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="bg-white px-4 pb-4">
            <div class="flex gap-3 overflow-x-auto scrollbar-hide" style="scrollbar-width: none; -ms-overflow-style: none;">
                <template x-for="filter in filters" :key="filter.id">
                    <button type="button" @click="activeFilter = filter.id; filterItems()"
                        :class="activeFilter === filter.id ?
                            'shrink-0 px-4 py-2 text-sm font-medium text-purple-600 bg-purple-50 rounded-lg whitespace-nowrap transition-colors' :
                            'shrink-0 px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg whitespace-nowrap transition-colors hover:bg-gray-200'">
                        <span x-text="filter.label"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Content Area -->
        <div class="px-4 pb-6">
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

            <!-- Ads Accounts List -->
            @if (isset($adsAccounts) && count($adsAccounts) > 0)
                <div id="ads-accounts-list" class="space-y-4" x-show="visibleItems.length > 0">
                    <template x-for="account in visibleItems" :key="account.order_id">
                        <div class="ads-account-item bg-white rounded-lg shadow-sm p-4 border border-gray-100"
                            :data-bm-id="account.bm_id" :data-ads-account="account.ads_account.toLowerCase()"
                            :data-status="account.status">
                            <!-- Ads Accounts List -->
                            <div id="ads-accounts-list" class="space-y-4" x-show="visibleItems.length > 0">
                                <template x-for="account in visibleItems" :key="account.order_id">
                                    <div class="ads-account-item bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                                        <!-- Account Info -->
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex-1">
                                                <h3 class="text-base font-semibold text-gray-900 mb-1"
                                                    x-text="account.ads_account"></h3>
                                                <p class="text-xs text-gray-500">BM ID: <span x-text="account.bm_id"></span>
                                                </p>
                                            </div>
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                                :class="getStatusClass(account.status)">
                                                <span x-text="getStatusLabel(account.status)"></span>
                                            </span>
                                        </div>

                                        <!-- Details -->
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Invoice:</span>
                                                <span class="font-medium text-gray-900"
                                                    x-text="account.invoice_number"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Pending Ads:</span>
                                                <span class="font-medium"
                                                    :class="account.pending_ads > 0 ? 'text-orange-600' : 'text-green-600'">
                                                    <span x-text="account.pending_ads"></span> / <span
                                                        x-text="account.quantity"></span>
                                                </span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Durasi:</span>
                                                <span class="font-medium text-gray-900">
                                                    <span x-text="account.duration"></span> Bulan
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Action Button -->
                                        <div class="mt-4">
                                            <template x-if="account.status === 'rejected' || !account.screening">
                                                <a :href="`/user/adsaccount/upload/${account.order_id}`"
                                                    class="w-full bg-purple-600 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 flex items-center justify-center gap-2 hover:bg-purple-700">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                                        </path>
                                                    </svg>
                                                    <span
                                                        x-text="account.status === 'rejected' ? 'Upload Ulang Screening' : 'Upload Screening'"></span>
                                                </a>
                                            </template>
                                            <template x-if="account.status === 'review'">
                                                <button disabled
                                                    class="w-full bg-gray-200 text-gray-600 font-semibold py-2.5 px-4 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Sedang Direview
                                                </button>
                                            </template>
                                            <template x-if="account.status === 'approve'">
                                                <button disabled
                                                    class="w-full bg-green-100 text-green-700 font-semibold py-2.5 px-4 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Screening Disetujui
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Empty State -->
                            <div x-show="visibleItems.length === 0 || accounts.length === 0"
                                class="flex flex-col items-center justify-center py-16">
                                <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">No items found</h3>
                                <p class="text-sm text-gray-500 text-center">The list is currently empty.</p>
                            </div>
                        </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-16">
                    <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                        </path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No items found</h3>
                    <p class="text-sm text-gray-500 text-center">The list is currently empty.</p>
                </div>
            @endif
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
            scrollbar-width: none;
        }

        /* Smooth scrolling */
        .scrollbar-hide {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        /* Navigation Tab Active State */
        .nav-tab.active {
            color: #9333ea;
            background-color: #f3e8ff;
        }

        /* Filter Button Active State */
        .filter-btn.active {
            color: #9333ea;
            background-color: #f3e8ff;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function adsAccountFilter() {
            // Format accounts data
            const rawAccounts = @json(isset($adsAccounts) ? $adsAccounts : []);
            const formattedAccounts = rawAccounts.map(account => ({
                order_id: account.order_id,
                invoice_number: account.invoice_number,
                bm_id: account.bm_id,
                ads_account: account.ads_account,
                quantity: account.quantity || 0,
                duration: account.duration || 0,
                pending_ads: account.pending_ads || 0,
                screening: account.screening,
                status: account.screening_status || 'belum_upload'
            }));

            return {
                // State
                activeTab: 'ads-accounts',
                activeFilter: 'all',
                searchTerm: '',
                accounts: formattedAccounts,

                // Tabs configuration
                tabs: [{
                        id: 'bm-id',
                        label: 'BM ID'
                    },
                    {
                        id: 'ads-accounts',
                        label: 'Ads Accounts'
                    },
                    {
                        id: 'pending-ads',
                        label: 'Pending Ads'
                    },
                    {
                        id: 'accounts',
                        label: 'Accounts'
                    }
                ],

                // Filters configuration
                filters: [{
                        id: 'all',
                        label: 'Semua Status'
                    },
                    {
                        id: 'aktif',
                        label: 'Aktif'
                    },
                    {
                        id: 'expired',
                        label: 'Expired'
                    },
                    {
                        id: 'restricted',
                        label: 'Restricted'
                    }
                ],

                // Computed: Filtered items
                get visibleItems() {
                    return this.accounts.filter(account => {
                        // Status filter
                        if (this.activeFilter !== 'all') {
                            const statusMap = {
                                'aktif': 'approve',
                                'expired': 'expired',
                                'restricted': 'restricted'
                            };
                            if (account.status !== statusMap[this.activeFilter]) {
                                return false;
                            }
                        }

                        // Search filter
                        if (this.searchTerm) {
                            const searchLower = this.searchTerm.toLowerCase();
                            const matchesAdsAccount = (account.ads_account || '').toLowerCase().includes(
                                searchLower);
                            const matchesBmId = (account.bm_id || '').toLowerCase().includes(searchLower);
                            if (!matchesAdsAccount && !matchesBmId) {
                                return false;
                            }
                        }

                        return true;
                    });
                },

                // Methods
                filterItems() {
                    // Reactive filtering is handled by computed property
                    // This method can be used for additional logic if needed
                },

                getStatusLabel(status) {
                    const statusMap = {
                        'review': 'REVIEW',
                        'rejected': 'DITOLAK',
                        'approve': 'AKTIF'
                    };
                    return statusMap[status] || 'BELUM UPLOAD';
                },

                getStatusClass(status) {
                    const statusMap = {
                        'review': 'bg-yellow-100 text-yellow-700',
                        'rejected': 'bg-red-100 text-red-700',
                        'approve': 'bg-green-100 text-green-700'
                    };
                    return statusMap[status] || 'bg-gray-100 text-gray-700';
                },

                handleAddClick() {
                    // Handle add button click
                    console.log('Add button clicked');
                    // window.location.href = '{{ route('user.buyads.index') }}';
                }
            }
        }
    </script>
@endpush
