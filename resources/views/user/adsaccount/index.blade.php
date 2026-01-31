@extends('user.layouts.mobile')

@section('title', 'Ads Account')
@section('content')
    <div class="min-h-screen bg-white">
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
                <button type="button" data-nav="bm-id"
                    class="nav-tab shrink-0 px-4 py-2 text-sm font-medium text-gray-600 whitespace-nowrap transition-colors cursor-pointer">
                    BM ID
                </button>
                <button type="button" data-nav="ads-accounts"
                    class="nav-tab shrink-0 px-4 py-2 text-sm font-medium text-purple-600 bg-purple-50 rounded-lg whitespace-nowrap transition-colors active cursor-pointer">
                    Ads Accounts
                </button>
                <button type="button" data-nav="pending-ads"
                    class="nav-tab shrink-0 px-4 py-2 text-sm font-medium text-gray-600 whitespace-nowrap transition-colors cursor-pointer">
                    Pending Ads
                </button>
                <button type="button" data-nav="accounts"
                    class="nav-tab shrink-0 px-4 py-2 text-sm font-medium text-gray-600 whitespace-nowrap transition-colors cursor-pointer">
                    Accounts
                </button>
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
                    <input type="text" id="search-input" placeholder="Cari Ads Accounts"
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <button type="button" id="add-button"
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
                <button type="button" data-filter="all"
                    class="filter-btn shrink-0 px-4 py-2 text-sm font-medium text-purple-600 bg-purple-50 rounded-lg whitespace-nowrap transition-colors active cursor-pointer">
                    Semua Status
                </button>
                <button type="button" data-filter="aktif"
                    class="filter-btn shrink-0 px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg whitespace-nowrap transition-colors hover:bg-gray-200 cursor-pointer">
                    Aktif
                </button>
                <button type="button" data-filter="expired"
                    class="filter-btn shrink-0 px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg whitespace-nowrap transition-colors hover:bg-gray-200 cursor-pointer">
                    Expired
                </button>
                <button type="button" data-filter="restricted"
                    class="filter-btn shrink-0 px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg whitespace-nowrap transition-colors hover:bg-gray-200 cursor-pointer">
                    Restricted
                </button>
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

            <!-- BM ID Content -->
            @include('user.adsaccount.bmid')

            <!-- Ads Accounts Content -->
            @include('user.adsaccount.adds')

            <!-- Pending Ads Content -->
            @include('user.adsaccount.pending')

            <!-- Accounts Content -->
            <div id="nav-content-accounts" class="nav-content" style="display: none;">
                <div class="space-y-4">
                    <!-- Contoh Data Accounts -->
                    <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h3 class="text-base font-semibold text-gray-900 mb-1">Account Manager</h3>
                                <p class="text-xs text-gray-500">john.doe@example.com</p>
                            </div>
                            <span
                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                ACTIVE
                            </span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Role:</span>
                                <span class="font-medium text-gray-900">Admin</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Login:</span>
                                <span class="font-medium text-gray-900">20 Jan 2024</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-100">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h3 class="text-base font-semibold text-gray-900 mb-1">Account Manager</h3>
                                <p class="text-xs text-gray-500">jane.smith@example.com</p>
                            </div>
                            <span
                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                ACTIVE
                            </span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Role:</span>
                                <span class="font-medium text-gray-900">User</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Login:</span>
                                <span class="font-medium text-gray-900">19 Jan 2024</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Empty State for Accounts -->
                <div id="empty-state-accounts" class="flex flex-col items-center justify-center py-16"
                    style="display: none;">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No items found</h3>
                    <p class="text-sm text-gray-500 text-center">The list is currently empty.</p>
                </div>
            </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            // Navigation Tabs
            const navTabs = document.querySelectorAll('.nav-tab');
            let currentNav = 'ads-accounts'; // Default active tab

            function switchNavContent(navType) {
                // Hide all nav content
                document.querySelectorAll('.nav-content').forEach(content => {
                    content.style.display = 'none';
                });

                // Show selected nav content
                const selectedContent = document.getElementById('nav-content-' + navType);
                if (selectedContent) {
                    selectedContent.style.display = 'block';
                }

                // Update active tab styling
                navTabs.forEach(tab => {
                    const tabNav = tab.getAttribute('data-nav');
                    if (tabNav === navType) {
                        tab.classList.add('active', 'text-purple-600', 'bg-purple-50', 'rounded-lg');
                        tab.classList.remove('text-gray-600');
                    } else {
                        tab.classList.remove('active', 'text-purple-600', 'bg-purple-50', 'rounded-lg');
                        tab.classList.add('text-gray-600');
                    }
                });

                currentNav = navType;

                // Update search placeholder based on active tab
                if (searchInput) {
                    const placeholders = {
                        'bm-id': 'Cari BM ID',
                        'ads-accounts': 'Cari Ads Accounts',
                        'pending-ads': 'Cari Pending Ads',
                        'accounts': 'Cari Accounts'
                    };
                    searchInput.placeholder = placeholders[navType] || 'Cari...';
                }

                // Reset filter when switching tabs (only apply filter for ads-accounts)
                if (navType === 'ads-accounts') {
                    filterAdsAccounts(currentFilter, currentSearchTerm);
                } else {
                    // Clear search when switching to other tabs
                    if (searchInput) {
                        searchInput.value = '';
                        currentSearchTerm = '';
                    }
                }
            }

            navTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const navType = this.getAttribute('data-nav');
                    switchNavContent(navType);
                });
            });

            // Initialize with default tab
            switchNavContent(currentNav);

            // Filter Buttons
            const filterButtons = document.querySelectorAll('.filter-btn');
            const adsAccountItems = document.querySelectorAll('.ads-account-item');
            let currentFilter = 'all';
            let currentSearchTerm = '';

            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Only filter when Ads Accounts tab is active
                    if (currentNav !== 'ads-accounts') {
                        return;
                    }

                    filterButtons.forEach(b => {
                        b.classList.remove('active', 'text-purple-600', 'bg-purple-50');
                        b.classList.add('text-gray-600', 'bg-gray-100');
                    });
                    this.classList.add('active', 'text-purple-600', 'bg-purple-50');
                    this.classList.remove('text-gray-600', 'bg-gray-100');

                    currentFilter = this.getAttribute('data-filter');
                    filterAdsAccounts(currentFilter, currentSearchTerm);
                });
            });

            // Search Functionality
            const searchInput = document.getElementById('search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    // Only filter when Ads Accounts tab is active
                    if (currentNav !== 'ads-accounts') {
                        return;
                    }

                    currentSearchTerm = this.value.toLowerCase();
                    filterAdsAccounts(currentFilter, currentSearchTerm);
                });
            }

            // Filter function
            function filterAdsAccounts(statusFilter = 'all', searchTerm = '') {
                let visibleCount = 0;

                adsAccountItems.forEach(item => {
                    const status = item.getAttribute('data-status');
                    const adsAccount = item.getAttribute('data-ads-account') || '';
                    const bmId = item.getAttribute('data-bm-id') || '';

                    let show = true;

                    // Status filter
                    if (statusFilter && statusFilter !== 'all') {
                        if (statusFilter === 'aktif' && status !== 'approve') {
                            show = false;
                        } else if (statusFilter === 'expired' && status !== 'expired') {
                            show = false;
                        } else if (statusFilter === 'restricted' && status !== 'restricted') {
                            show = false;
                        }
                    }

                    // Search filter
                    if (searchTerm) {
                        const matchesSearch = adsAccount.includes(searchTerm) || bmId.toLowerCase()
                            .includes(searchTerm);
                        if (!matchesSearch) {
                            show = false;
                        }
                    }

                    if (show) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Show/hide empty state
                const emptyState = document.getElementById('empty-state');
                const adsAccountsList = document.getElementById('ads-accounts-list');

                if (visibleCount === 0) {
                    if (emptyState) emptyState.style.display = 'flex';
                    if (adsAccountsList) adsAccountsList.style.display = 'none';
                } else {
                    if (emptyState) emptyState.style.display = 'none';
                    if (adsAccountsList) adsAccountsList.style.display = 'block';
                }
            }

            // Initialize filter on page load
            filterAdsAccounts(currentFilter, currentSearchTerm);

            // Add Button (placeholder)
            const addButton = document.getElementById('add-button');
            if (addButton) {
                addButton.addEventListener('click', function() {
                    // Handle add button click
                    console.log('Add button clicked');
                    // You can redirect to create page or show modal
                    // window.location.href = '{{ route('user.buyads.index') }}';
                });
            }
        });
    </script>
@endpush
