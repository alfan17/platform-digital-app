<div id="nav-content-ads-accounts" class="nav-content space-y-4"
    style="display: {{ isset($adsAccounts) && count($adsAccounts) > 0 ? 'block' : 'none' }};">
    @if (isset($adsAccounts) && count($adsAccounts) > 0)
        @foreach ($adsAccounts as $account)
            <div class="ads-account-item bg-white rounded-lg shadow-sm p-4 border border-gray-100"
                data-bm-id="{{ $account['bm_id'] }}" data-ads-account="{{ strtolower($account['ads_account']) }}"
                data-status="{{ $account['screening_status'] ?? 'belum_upload' }}">
                <!-- Account Info -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h3 class="text-base font-semibold text-gray-900 mb-1">{{ $account['ads_account'] }}
                        </h3>
                        <p class="text-xs text-gray-500">BM ID: {{ $account['bm_id'] }}</p>
                    </div>
                    @php
                        $statusMap = [
                            'review' => ['label' => 'REVIEW', 'class' => 'bg-yellow-100 text-yellow-700'],
                            'rejected' => ['label' => 'DITOLAK', 'class' => 'bg-red-100 text-red-700'],
                            'approve' => ['label' => 'AKTIF', 'class' => 'bg-green-100 text-green-700'],
                        ];
                        $screeningStatus = $account['screening_status'] ?? null;
                        $map =
                            $screeningStatus && isset($statusMap[$screeningStatus])
                                ? $statusMap[$screeningStatus]
                                : ['label' => 'BELUM UPLOAD', 'class' => 'bg-gray-100 text-gray-700'];
                    @endphp
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $map['class'] }}">
                        {{ $map['label'] }}
                    </span>
                </div>

                <!-- Details -->
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Invoice:</span>
                        <span class="font-medium text-gray-900">{{ $account['invoice_number'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Pending Ads:</span>
                        <span
                            class="font-medium {{ ($account['pending_ads'] ?? 0) > 0 ? 'text-orange-600' : 'text-green-600' }}">
                            {{ $account['pending_ads'] ?? 0 }} / {{ $account['quantity'] ?? 0 }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Durasi:</span>
                        <span class="font-medium text-gray-900">{{ $account['duration'] ?? 0 }} Bulan</span>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="mt-4">
                    @if (($account['screening_status'] ?? null) === 'rejected' || !($account['screening'] ?? null))
                        <a href="{{ route('user.adsaccount.upload', $account['order_id']) }}"
                            class="w-full bg-purple-600 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 flex items-center justify-center gap-2 hover:bg-purple-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            {{ ($account['screening_status'] ?? null) === 'rejected' ? 'Upload Ulang Screening' : 'Upload Screening' }}
                        </a>
                    @elseif(($account['screening_status'] ?? null) === 'review')
                        <button disabled
                            class="w-full bg-gray-200 text-gray-600 font-semibold py-2.5 px-4 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Sedang Direview
                        </button>
                    @elseif(($account['screening_status'] ?? null) === 'approve')
                        <button disabled
                            class="w-full bg-green-100 text-green-700 font-semibold py-2.5 px-4 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Screening Disetujui
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
    <!-- Empty State for Ads Accounts -->
    <div id="empty-state-ads-accounts" class="flex flex-col items-center justify-center py-16"
        style="display: {{ isset($adsAccounts) && count($adsAccounts) > 0 ? 'none' : 'flex' }};">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No items found</h3>
        <p class="text-sm text-gray-500 text-center">The list is currently empty.</p>
    </div>
</div>
