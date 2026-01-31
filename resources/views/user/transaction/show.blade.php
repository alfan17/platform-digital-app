@extends('user.layouts.mobile')

@section('title', 'Detail Transaksi')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white px-4 py-4 shadow-sm sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('user.transaction.index') }}" class="mr-3">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                    <h1 class="text-lg font-bold text-gray-900">Detail Transaksi</h1>
                </div>
            </div>
        </div>

        <div class="px-4 py-6 space-y-4">
            <!-- Info utama -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-500">ID Transaksi</p>
                        <p class="text-base font-semibold text-gray-900">{{ $order->invoice_number }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $order->created_at->locale('id')->translatedFormat('l, d F Y H.i') }}</p>
                    </div>
                    @php
                        $statusMap = [
                            'pending' => ['label' => 'BELUM DIBAYAR', 'class' => 'bg-pink-500'],
                            'paid' => ['label' => 'SUDAH DIBAYAR', 'class' => 'bg-green-500'],
                            'process' => ['label' => 'DIPROSES', 'class' => 'bg-yellow-500'],
                            'expired' => ['label' => 'KADALUARSA', 'class' => 'bg-gray-500'],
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
            </div>

            <!-- Detail item -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Rincian Pembelian</h2>
                <div class="divide-y divide-gray-100">
                    @foreach ($order->details as $detail)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $detail->item_name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Durasi: {{ $detail->duration }} bulan</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Qty:
                                    {{ $detail->quantity }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Harga</p>
                                <p class="text-sm font-semibold text-gray-900">Rp
                                    {{ number_format($detail->price, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500 mt-1">Total</p>
                                <p class="text-sm font-semibold text-gray-900">Rp
                                    {{ number_format($detail->total_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ringkasan -->
            @php $grandTotal = $order->details->sum('total_price'); @endphp
            <div class="bg-white rounded-lg shadow-sm p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500">Total Pembayaran</p>
                        <p class="text-lg font-bold text-gray-900 mt-0.5">Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        @if ($order->status === 'pending')
                            <button id="btn-bayar"
                                class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">Bayar
                                Sekarang</button>
                        @else
                            <a href="{{ route('user.transaction.index') }}"
                                class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg text-sm font-semibold">Kembali</a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tombol Download Bukti Transaksi (hanya untuk yang sudah dibayar) -->
            @if ($order->status === 'paid')
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Bukti Transaksi</h3>
                    <a href="{{ route('user.transaction.download-proof', $order->id) }}"
                        class="flex items-center justify-center gap-2 w-full bg-green-600 text-white px-5 py-3 rounded-lg text-sm font-semibold hover:bg-green-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                            </path>
                        </svg>
                        Download Bukti Transaksi (PNG)
                    </a>
                    <p class="text-xs text-gray-500 mt-2 text-center">Klik tombol di atas untuk mengunduh bukti transaksi
                        dalam format gambar PNG</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Konfirmasi Password -->
    <div id="modal-password" class="fixed inset-0 z-10 items-center justify-center" style="display: none;">
        <!-- Overlay Background (Transparan) -->
        <div id="modal-overlay" class="absolute inset-0 bg-black opacity-50"></div>

        <!-- Modal Content (Tidak Transparan) -->
        <div id="modal-content" class="relative bg-white rounded-lg shadow-lg p-6 mx-4 max-w-md w-full">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Konfirmasi Pembayaran</h3>
                <button id="btn-close-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-2">Total yang harus dibayar:</p>
                <p class="text-xl font-bold text-gray-900">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
            </div>

            <form id="form-payment">
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Masukkan Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Password Anda">
                    <div id="password-error" class="text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <div class="flex gap-3">
                    <button type="button" id="btn-cancel"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-payment"
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="btn-submit-text">Bayar</span>
                        <span id="btn-submit-loading" class="hidden">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const $modalPassword = $('#modal-password');
            const $formPayment = $('#form-payment');
            const $passwordInput = $('#password');
            const $passwordError = $('#password-error');
            const $btnSubmitPayment = $('#btn-submit-payment');
            const $btnSubmitText = $('#btn-submit-text');
            const $btnSubmitLoading = $('#btn-submit-loading');

            // Tampilkan modal ketika klik button Bayar Sekarang
            $(document).on('click', '#btn-bayar', function(e) {
                e.preventDefault();

                $modalPassword.css({
                    'display': 'flex',
                    'align-items': 'center',
                    'justify-content': 'center'
                });

                setTimeout(function() {
                    $passwordInput.focus();
                }, 100);
            });

            // Fungsi untuk menutup modal
            function closeModal() {
                $modalPassword.css('display', 'none');
                $formPayment[0].reset();
                $passwordError.addClass('hidden').text('');
                $btnSubmitPayment.prop('disabled', false);
                $btnSubmitText.removeClass('hidden');
                $btnSubmitLoading.addClass('hidden');
            }

            // Tutup modal ketika klik tombol close
            $(document).on('click', '#btn-close-modal', function(e) {
                e.preventDefault();
                closeModal();
            });

            // Tutup modal ketika klik tombol cancel
            $(document).on('click', '#btn-cancel', function(e) {
                e.preventDefault();
                closeModal();
            });

            // Tutup modal ketika klik di overlay atau di luar modal
            $(document).on('click', '#modal-overlay', function(e) {
                e.preventDefault();
                closeModal();
            });

            $modalPassword.on('click', function(e) {
                if ($(e.target).is('#modal-password')) {
                    closeModal();
                }
            });

            // Submit form pembayaran
            $formPayment.on('submit', function(e) {
                e.preventDefault();

                const password = $passwordInput.val().trim();

                // Validasi password
                if (!password) {
                    $passwordError.text('Password harus diisi.').removeClass('hidden');
                    return;
                }

                // Disable button dan tampilkan loading
                $btnSubmitPayment.prop('disabled', true);
                $btnSubmitText.addClass('hidden');
                $btnSubmitLoading.removeClass('hidden');
                $passwordError.addClass('hidden');

                // AJAX request menggunakan jQuery
                $.ajax({
                    url: '{{ route('user.transaction.pay', $order->id) }}',
                    method: 'POST',
                    data: {
                        password: password,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.success) {
                            // Tampilkan alert sukses
                            if (typeof showAlert !== 'undefined') {
                                showAlert('Berhasil!', data.message, 'success');
                            } else {
                                alert(data.message);
                            }

                            // Redirect atau reload halaman
                            setTimeout(function() {
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                } else {
                                    window.location.reload();
                                }
                            }, 1000);
                        } else {
                            // Tampilkan error
                            $passwordError.text(data.message ||
                                    'Terjadi kesalahan saat memproses pembayaran.')
                                .removeClass('hidden');
                            $passwordInput.focus().select();

                            // Enable button kembali
                            $btnSubmitPayment.prop('disabled', false);
                            $btnSubmitText.removeClass('hidden');
                            $btnSubmitLoading.addClass('hidden');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors)[0][0] || errorMessage;
                        }

                        $passwordError.text(errorMessage).removeClass('hidden');

                        // Enable button kembali
                        $btnSubmitPayment.prop('disabled', false);
                        $btnSubmitText.removeClass('hidden');
                        $btnSubmitLoading.addClass('hidden');
                    }
                });
            });
        });
    </script>
@endpush
