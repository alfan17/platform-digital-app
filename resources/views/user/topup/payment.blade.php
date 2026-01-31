@extends('user.layouts.mobile')

@section('title', 'Pembayaran Top Up')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white px-4 py-4 shadow-sm sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('user.topup.index') }}" class="mr-3">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                    <h1 class="text-lg font-bold text-gray-900">Pembayaran Top Up</h1>
                </div>
            </div>
        </div>

        <div class="px-4 py-6 space-y-4">
            <!-- Detail Top Up -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Detail Top Up</h3>
                <div class="space-y-3">
                    @if ($topUp->methodPayment->no_rekening)
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">No Rekening</span>
                            <div>
                                <span
                                    class="text-sm font-semibold text-gray-900">{{ $topUp->methodPayment->no_rekening }}</span>
                                <button class="text-blue-600"
                                    onclick="copyToClipboard('{{ $topUp->methodPayment->no_rekening }}')">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Transaction ID</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $topUp->transaction_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Nominal Top Up</span>
                        <span class="text-sm font-semibold text-gray-900">
                            Rp {{ number_format($topUp->amount, 0, ',', '.') }}
                        </span>
                    </div>
                    @if ($topUp->methodPayment)
                        @php
                            $fee = $topUp->methodPayment->fee ?? 0;
                            $tax = $topUp->methodPayment->tax ?? 0;
                            $taxAmount = $tax > 0 && $tax < 100 ? ($topUp->amount * $tax) / 100 : $tax;
                        @endphp
                        @if ($fee > 0)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Biaya Admin</span>
                                <span class="text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($fee, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                        @if ($taxAmount > 0)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Pajak</span>
                                <span class="text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($taxAmount, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                    @endif
                    <div class="border-t border-gray-200 pt-3">
                        <div class="flex justify-between">
                            <span class="text-base font-semibold text-gray-900">Total Pembayaran</span>
                            <span class="text-base font-bold text-blue-600">
                                Rp {{ number_format($topUp->total_amount ?? $topUp->amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @if ($topUp->expired_at)
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-xs text-gray-500">Batas Pembayaran</span>
                            <span
                                class="text-xs font-semibold {{ $topUp->expired_at->isPast() ? 'text-red-500' : 'text-orange-500' }}">
                                {{ $topUp->expired_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informasi Metode Pembayaran -->
            @if ($topUp->methodPayment)
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">Informasi Pembayaran</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            @if ($topUp->methodPayment->logo)
                                <img src="{{ asset('storage/' . $topUp->methodPayment->logo) }}"
                                    alt="{{ $topUp->methodPayment->nama_bank ?? $topUp->methodPayment->bank }}"
                                    class="w-12 h-12 mr-3">
                            @else
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="text-sm font-bold text-blue-600">
                                        {{ substr($topUp->methodPayment->nama_bank ?? ($topUp->methodPayment->bank ?? 'BANK'), 0, 2) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ $topUp->methodPayment->nama_bank ?? $topUp->methodPayment->bank }}
                                </p>
                            </div>
                        </div>
                        @if ($topUp->methodPayment->deskripsi)
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-sm text-gray-700">{{ $topUp->methodPayment->deskripsi }}</p>
                            </div>
                        @endif
                        @if ($topUp->methodPayment->config && is_array($topUp->methodPayment->config))
                            @if (isset($topUp->methodPayment->config['account_number']))
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">No. Rekening</span>
                                        <span class="text-sm font-semibold text-gray-900">
                                            {{ $topUp->methodPayment->config['account_number'] }}
                                        </span>
                                    </div>
                                    @if (isset($topUp->methodPayment->config['account_name']))
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Atas Nama</span>
                                            <span class="text-sm font-semibold text-gray-900">
                                                {{ $topUp->methodPayment->config['account_name'] }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tata Cara Pembayaran -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Tata Cara Pembayaran</h3>
                <ol class="space-y-3 list-decimal list-inside text-sm text-gray-700">
                    <li>Transfer sesuai total pembayaran ke rekening yang tertera di atas</li>
                    <li>Pastikan nominal transfer sesuai dengan total pembayaran</li>
                    <li>Upload bukti transfer di form di bawah</li>
                    <li>Tunggu konfirmasi dari admin (maksimal 1x24 jam)</li>
                    <li>Saldo akan otomatis ditambahkan setelah pembayaran dikonfirmasi</li>
                </ol>
            </div>

            <!-- Form Upload Bukti Pembayaran -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Upload Bukti Pembayaran</h3>
                <form action="{{ route('user.topup.upload-proof', $topUp->id) }}" method="POST"
                    enctype="multipart/form-data" id="uploadForm">
                    @csrf

                    @if ($topUp->proof_of_payment)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Bukti Pembayaran yang sudah diupload:</p>
                            <img src="{{ asset('storage/' . $topUp->proof_of_payment) }}" alt="Bukti Pembayaran"
                                class="w-full rounded-lg border border-gray-200">
                            <p class="text-xs text-gray-500 mt-2">Anda dapat mengupload ulang untuk mengganti bukti
                                pembayaran</p>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="proof_of_payment" class="block text-sm font-semibold text-gray-700 mb-2">
                            Pilih File Bukti Pembayaran
                        </label>
                        <input type="file" id="proof_of_payment" name="proof_of_payment" accept="image/*" required
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('proof_of_payment') border-red-500 @enderror"
                            onchange="previewImage(this)">
                        @error('proof_of_payment')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500">
                            Format: JPG, PNG, GIF (Maksimal 2MB)
                        </p>
                    </div>

                    <div id="imagePreview" class="mb-4 hidden">
                        <p class="text-sm text-gray-600 mb-2">Preview:</p>
                        <img id="preview" src="" alt="Preview"
                            class="w-full rounded-lg border border-gray-200 max-h-64 object-contain">
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 rounded-lg transition duration-200 shadow-lg">
                        {{ $topUp->proof_of_payment ? 'Ubah Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function previewImage(input) {
            const previewDiv = document.getElementById('imagePreview');
            const previewImg = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewDiv.classList.remove('hidden');
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                previewDiv.classList.add('hidden');
            }
        }

        // Form validation
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('proof_of_payment');
            if (!fileInput.files || !fileInput.files[0]) {
                e.preventDefault();
                alert('Silakan pilih file bukti pembayaran terlebih dahulu');
                return false;
            }

            const file = fileInput.files[0];
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                e.preventDefault();
                alert('Ukuran file terlalu besar. Maksimal 2MB');
                return false;
            }

            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                e.preventDefault();
                alert('Format file tidak valid. Gunakan JPG, PNG, atau GIF');
                return false;
            }
        });

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Bisa tambahkan toast notification di sini
                showAlert('Success', 'No Rekening berhasil disalin: ' + text, 'success');
            }, function(err) {
                showAlert('Error', 'Gagal menyalin: ' + err, 'error');
            });
        }
    </script>
@endpush
