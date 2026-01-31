@extends('user.layouts.mobile')

@section('title', 'Buy Ads')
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
                    <h1 class="text-lg font-bold text-gray-900">Buy Ads Account</h1>
                </div>
            </div>
        </div>

        <div class="px-4 py-6">
            <!-- Jumlah Ads Account -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Jumlah Ads Account</h3>
                        <p class="text-xs text-gray-500 mt-1" id="jumlahBulan">1 Bulan</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="decreaseQuantity()"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                            </svg>
                        </button>

                        <span id="adsCount" class="text-base font-semibold text-gray-900 min-w-[40px] text-center">1</span>
                        <button type="button" onclick="increaseQuantity()"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Samakan Durasi -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex items-start">
                    <div class="mr-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input id="syncDuration" type="checkbox" onchange="toggleSyncDuration(this)"
                                class="sr-only peer" />
                            <div
                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                        </label>
                    </div>
                    <div class="flex-1">
                        <label for="syncDuration" class="text-base font-semibold text-gray-900 cursor-pointer block">
                            Samakan Durasi
                        </label>
                        <p class="text-xs text-gray-500 mt-1">
                            Jika diaktifkan, semua durasi yang dibeli akan disamakan
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ads Account Items -->
            <div id="adsItemsContainer">
                <div class="mb-3">
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Item Ads Account</h3>
                    <div class="space-y-3" id="adsItemsList">
                        <!-- Item will be added dynamically -->
                    </div>
                </div>
            </div>

            <!-- Summary & Checkout -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-20">
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
                    <span class="text-sm font-semibold text-gray-700">Total Item</span>
                    <span id="totalItems" class="text-base font-bold text-gray-900">0</span>
                </div>
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
                    <span class="text-sm font-semibold text-gray-700">Total Harga</span>
                    <span id="totalPrice" class="text-lg font-bold text-blue-600">Rp 0</span>
                </div>
                <button onclick="checkout()"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
                    Checkout
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // CSRF token for AJAX
        const CSRF_TOKEN = '{{ csrf_token() }}';
        let adsCount = 1;
        let items = [];
        let syncDuration = false;

        // Initialize dengan menambahkan item pertama
        function initializeItems() {
            if (!syncDuration) {
                addAdsItem(1, 1);
            }
        }

        // Initialize dengan delay setelah semua fungsi didefinisikan
        setTimeout(function() {
            initializeItems();
            updateSummary();
        }, 100);

        function increaseQuantity() {
            adsCount++;
            document.getElementById('adsCount').textContent = adsCount;
            document.getElementById('jumlahBulan').textContent = adsCount + ' Bulan';

            if (!syncDuration) {
                // Switch aktif: update quantity item 1
                // items[1].quantity++;
                // document.getElementById('item-count-1').textContent = items[1].quantity;

                // Update subtitle bulan
                // const subtitle = document.querySelector('#item-1 .text-xs.text-gray-500');
                // if (subtitle) {
                //     subtitle.textContent = `(${items[1].quantity} Bulan)`;
                // }
                addAdsItem(adsCount, 1);
            }
            // else {
            // Switch tidak aktif: tambahkan item baru
            // }

            updateSummary();
        }

        function decreaseQuantity() {
            if (adsCount > 1) {
                adsCount--;
                document.getElementById('adsCount').textContent = adsCount;
                document.getElementById('jumlahBulan').textContent = adsCount + ' Bulan';

                if (!syncDuration) {
                    // Switch aktif: update quantity item 1
                    // items[1].quantity--;
                    // document.getElementById('item-count-1').textContent = items[1].quantity;

                    // Update subtitle bulan
                    // const subtitle = document.querySelector('#item-1 .text-xs.text-gray-500');
                    // if (subtitle) {
                    //     subtitle.textContent = `(${items[1].quantity} Bulan)`;
                    // }
                    removeAdsItem(adsCount + 1);
                }
                // else {
                // Switch tidak aktif: hapus item
                // }

                updateSummary();
            }
        }

        function addAdsItem(index, defaultQuantity = 1) {
            // Menambah item ads account baru berdasarkan jumlah yang dipilih
            const container = document.getElementById('adsItemsList');
            const itemDiv = document.createElement('div');
            itemDiv.className = 'bg-gray-50 rounded-lg p-3';
            itemDiv.id = `item-${index}`;


            // Tentukan label berdasarkan sync status
            let title = syncDuration ? 'Ads Account' : `Ads Account ${index}`;
            let subtitle = syncDuration ? `(${index} Bulan)` : `(${defaultQuantity} Bulan)`;

            itemDiv.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex-1 mr-3">
                <h4 class="text-sm font-semibold text-gray-900">${title} <span class="text-xs text-gray-500 mt-1">${subtitle}</span></h4>
            </div>
            <div class="flex flex-row items-center gap-3">
                <button 
                    type="button" 
                    onclick="decreaseItemQuantity(${index})" 
                    class="w-8 h-8 flex items-center justify-center rounded-full bg-white hover:bg-gray-100 text-gray-700 transition duration-200 border border-gray-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </button>
                <span id="item-count-${index}" class="text-sm font-semibold text-gray-900 min-w-[30px] text-center">${ syncDuration ? index : defaultQuantity}</span>
                <button 
                    type="button" 
                    onclick="increaseItemQuantity(${index})" 
                    class="w-8 h-8 flex items-center justify-center rounded-full bg-white hover:bg-gray-100 text-gray-700 transition duration-200 border border-gray-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>
        </div>
    `;
            container.appendChild(itemDiv);

            // Initialize item data
            if (!items[index]) {
                items[index] = {
                    quantity: defaultQuantity
                };
            }
        }

        function removeAdsItem(index) {
            const itemDiv = document.getElementById(`item-${index}`);
            if (itemDiv) {
                itemDiv.remove();
                delete items[index];
            }
        }

        function increaseItemQuantity(index) {
            // Menambah QUANTITY (jumlah) item, bukan menambah item baru
            if (!items[index]) {
                items[index] = {
                    quantity: 1
                };
            }
            items[index].quantity++;
            console.log('item - ' + index, items[index].quantity, items);

            // Update quantity display
            document.getElementById(`item-count-${index}`).textContent = items[index].quantity;

            // Update subtitle bulan
            const subtitle = document.querySelector(`#item-${index} .text-xs.text-gray-500`);
            if (subtitle) {
                subtitle.textContent = `(${items[index].quantity} Bulan)`;
            }

            updateSummary();
        }

        function decreaseItemQuantity(index) {
            // Mengurangi QUANTITY (jumlah) item, bukan menghapus item
            if (items[index] && items[index].quantity > 1) {
                items[index].quantity--;

                // Update quantity display
                document.getElementById(`item-count-${index}`).textContent = items[index].quantity;

                // Update subtitle bulan
                const subtitle = document.querySelector(`#item-${index} .text-xs.text-gray-500`);
                if (subtitle) {
                    subtitle.textContent = `(${items[index].quantity} Bulan)`;
                }

                updateSummary();
            }
        }

        function toggleSyncDuration(checkbox) {
            syncDuration = checkbox.checked;

            // Clear current items
            const container = document.getElementById('adsItemsList');
            container.innerHTML = '';
            items = {};

            if (syncDuration) {
                // Switch aktif: tampilkan 1 item dengan quantity = 1 (default)
                addAdsItem(1, 1);
            } else {
                // Switch tidak aktif: tampilkan sesuai adsCount dengan quantity masing-masing
                for (let i = 1; i <= adsCount; i++) {
                    addAdsItem(i, 1);
                }
            }

            updateSummary();
        }

        function updateSummary() {
            let totalItems = 0;
            let totalPrice = 0;
            const itemPrice = 500000;

            if (syncDuration) {
                // Satu item dengan durasi disamakan: harga dikali jumlah bulan (adsCount)
                const qty = items[1] ? (items[1].quantity || 0) : 0;
                totalItems = qty;
                totalPrice = itemPrice * qty * adsCount;
            } else {
                // Calculate totals berdasarkan QUANTITY per item
                for (let i = 1; i <= adsCount; i++) {
                    if (items[i]) {
                        totalItems += items[i].quantity;
                        totalPrice += itemPrice * items[i].quantity;
                    }
                }
            }

            document.getElementById('totalItems').textContent = totalItems;
            document.getElementById('totalPrice').textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
        }

        function checkout() {
            const payloadItems = {};
            for (let i = 1; i <= adsCount; i++) {
                if (items[i]) {
                    payloadItems[i] = {
                        quantity: items[i].quantity
                    };
                }
            }

            $.ajax({
                url: "{{ route('user.buyads.order.store') }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                contentType: 'application/json; charset=UTF-8',
                dataType: 'json',
                data: JSON.stringify({
                    items: payloadItems,
                    adsCount: adsCount,
                    syncDuration: !!syncDuration,
                }),
                success: function(data) {
                    showAlert(data.title, data.text, data.icon).then(() => {
                        window.location.href = data.redirect;
                    });
                },
                error: function(xhr) {
                    let msg = 'Gagal melakukan checkout';
                    try {
                        const res = xhr.responseJSON || JSON.parse(xhr.responseText);

                        if (res && res.message) msg = res.message;
                        showAlert(res.title, res.text, res.icon).then(() => {
                            window.location.href = location.href;
                        });
                    } catch (_) {
                        showAlert('Gagal', msg, 'error').then(() => {
                            window.location.href = location.href;
                        });
                    }
                }
            });
        }
    </script>
@endpush
