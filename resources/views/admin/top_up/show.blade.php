@extends('admin.layouts.app')

@section('title', 'Detail Top Up')
@section('content')
    <div class="max-w-full px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Detail Top Up</h1>
            <div class="flex space-x-2">
                @if ($topUp->payment_status === 'pending')
                    <button type="button" onclick="confirmValidate()"
                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded cursor-pointer">
                        Validasi Top Up
                    </button>
                @endif
                @if ($topUp->payment_status === 'success')
                    <button type="button" onclick="confirmUnvalidate()"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Unvalidasi Top Up
                    </button>
                @endif
                <a href="{{ route('top-up.edit', $topUp) }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('top-up.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informasi Utama -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Top Up</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Transaction ID</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono">{{ $topUp->transaction_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            <span
                                class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $topUp->status_badge }}">
                                {{ $topUp->status_text }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Jumlah</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $topUp->formatted_amount }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Method Payment</label>
                            <p class="mt-1 text-sm text-gray-900">
                                @if ($topUp->methodPayment)
                                    {{ $topUp->methodPayment->bank }} - {{ $topUp->methodPayment->owner_name }}
                                @else
                                    Cash/Offline
                                @endif
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Tanggal Dibuat</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $topUp->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Tanggal Expired</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $topUp->formatted_expired_at }}</p>
                        </div>

                        @if ($topUp->processed_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Tanggal Diproses</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $topUp->formatted_processed_at }}</p>
                            </div>
                        @endif

                        @if ($topUp->completed_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Tanggal Selesai</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $topUp->formatted_completed_at }}</p>
                            </div>
                        @endif

                        @if ($topUp->ip_address)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">IP Address</label>
                                <p class="mt-1 text-sm text-gray-900 font-mono">{{ $topUp->ip_address }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($topUp->admin_notes)
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-500">Catatan Admin</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $topUp->admin_notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Bukti Pembayaran -->
                @if ($topUp->proof_of_payment)
                    <div class="bg-white shadow-md rounded-lg p-6 mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Bukti Pembayaran</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Gambar Bukti Bayar</label>
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $topUp->proof_of_payment) }}" alt="Bukti Pembayaran"
                                        class="w-full rounded-lg border border-gray-200 cursor-pointer hover:opacity-90 transition-opacity"
                                        onclick="openImageModal('{{ asset('storage/' . $topUp->proof_of_payment) }}')">
                                    <div
                                        class="absolute inset-0  group-hover:bg-opacity-10 rounded-lg transition-all flex items-center justify-center">
                                        <span class="text-white opacity-0 group-hover:opacity-100 text-sm font-medium">Klik
                                            untuk memperbesar</span>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-gray-500">Klik gambar untuk melihat dalam ukuran penuh</p>
                            </div>

                            <div>
                                <a href="{{ asset('storage/' . $topUp->proof_of_payment) }}" target="_blank"
                                    class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Buka di Tab Baru
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white shadow-md rounded-lg p-6 mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Bukti Pembayaran</h3>
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Belum ada bukti pembayaran yang diupload</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Informasi User -->
            <div>
                <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi User</h3>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nama</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $topUp->user->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $topUp->user->email }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">No. Telepon</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $topUp->user->no_telp ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Role</label>
                            <span
                                class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $topUp->user->role == '1' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $topUp->user->role == '1' ? 'Admin' : 'User' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if ($topUp->processedBy)
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Diproses Oleh</h3>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Nama Admin</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $topUp->processedBy->name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $topUp->processedBy->email }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        {{-- <div class="mt-6 flex justify-end space-x-2">
            <form action="{{ route('top-up.destroy', $topUp) }}" method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus top up ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Hapus Top Up
                </button>
            </form>
        </div> --}}
    </div>

    <!-- Modal untuk melihat gambar dalam ukuran penuh -->
    @if ($topUp->proof_of_payment)
        <div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-75"
            onclick="closeImageModal()">
            <div class="relative max-w-4xl max-h-[30vh] p-4" onclick="event.stopPropagation()">
                <button onclick="closeImageModal()"
                    class="absolute top-2 right-2 text-white hover:text-gray-300 bg-black bg-opacity-50 rounded-full p-2 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
                <img id="modalImage" src="" alt="Bukti Pembayaran" class="max-w-full max-h-[90vh] rounded-lg">
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Fungsi untuk membuka modal gambar
            window.openImageModal = function(imageSrc) {
                var $modal = $('#imageModal');
                var $modalImage = $('#modalImage');

                if ($modal.length && $modalImage.length) {
                    $modalImage.attr('src', imageSrc);
                    $modal.removeClass('hidden').addClass('flex');
                    $('body').css('overflow', 'hidden');
                }
            };

            // Fungsi untuk menutup modal gambar
            window.closeImageModal = function() {
                var $modal = $('#imageModal');

                if ($modal.length) {
                    $modal.addClass('hidden').removeClass('flex');
                    $('body').css('overflow', 'auto');
                }
            };

            // Tutup modal saat tekan ESC
            $(document).on('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeImageModal();
                }
            });
        });

        // Fungsi validasi top up
        function confirmValidate() {
            Swal.fire({
                title: 'Validasi Top Up?',
                html: `
                    <div class="text-left">
                        <p class="mb-2"><strong>Transaction ID:</strong> {{ $topUp->transaction_id }}</p>
                        <p class="mb-2"><strong>User:</strong> {{ $topUp->user->name }} ({{ $topUp->user->email }})</p>
                        <p class="mb-2"><strong>Jumlah:</strong> {{ $topUp->formatted_amount }}</p>
                        <p class="mb-2"><strong>Method Payment:</strong> 
                            @if ($topUp->methodPayment)
                                {{ $topUp->methodPayment->bank }} - {{ $topUp->methodPayment->owner_name }}
                            @else
                                Cash/Offline
                            @endif
                        </p>
                        <p class="mt-4 text-sm text-gray-600">Apakah Anda yakin ingin memvalidasi top up ini? Saldo akan ditambahkan ke akun user.</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Validasi',
                cancelButtonText: 'Batal',
                showLoaderOnConfirm: true,
                preConfirm: function() {
                    return $.ajax({
                        url: '{{ route('top-up.validate', $topUp) }}',
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        dataType: 'json'
                    }).then(function(response) {
                        return response;
                    }).catch(function(xhr) {
                        var errorMessage = 'Terjadi kesalahan saat memproses validasi';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.showValidationMessage(errorMessage);
                        return Promise.reject(errorMessage);
                    });
                },
                allowOutsideClick: function() {
                    return !Swal.isLoading();
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: result.value.message ||
                            'Top up berhasil divalidasi dan saldo user telah ditambahkan.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        // Reload halaman untuk update status
                        window.location.reload();
                    });
                }
            }).catch(function(error) {
                Swal.fire({
                    title: 'Gagal!',
                    text: error || 'Terjadi kesalahan saat memproses validasi.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }

        // Fungsi unvalidasi top up
        function confirmUnvalidate() {
            Swal.fire({
                title: 'Unvalidasi Top Up?',
                html: `
                    <div class="text-left">
                        <p class="mb-2"><strong>Transaction ID:</strong> {{ $topUp->transaction_id }}</p>
                        <p class="mb-2"><strong>User:</strong> {{ $topUp->user->name }} ({{ $topUp->user->email }})</p>
                        <p class="mb-2"><strong>Jumlah:</strong> {{ $topUp->formatted_amount }}</p>
                        <p class="mb-2"><strong>Method Payment:</strong> 
                            @if ($topUp->methodPayment)
                                {{ $topUp->methodPayment->bank }} - {{ $topUp->methodPayment->nama_bank }}
                            @else
                                Cash/Offline
                            @endif
                        </p>
                        <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded">
                            <p class="text-sm text-red-800 font-semibold mb-1">⚠️ Peringatan!</p>
                            <p class="text-sm text-red-700">Tindakan ini akan:</p>
                            <ul class="text-sm text-red-700 list-disc list-inside mt-2">
                                <li>Menghapus mutation yang terkait dengan top up ini</li>
                                <li>Mengurangi saldo user sebesar {{ $topUp->formatted_amount }}</li>
                                <li>Mengubah status top up kembali ke pending</li>
                            </ul>
                        </div>
                        <p class="mt-4 text-sm text-gray-600">Apakah Anda yakin ingin mengunvalidasi top up ini?</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Unvalidasi',
                cancelButtonText: 'Batal',
                showLoaderOnConfirm: true,
                preConfirm: function() {
                    return $.ajax({
                        url: '{{ route('top-up.unvalidate', $topUp) }}',
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        dataType: 'json'
                    }).then(function(response) {
                        return response;
                    }).catch(function(xhr) {
                        var errorMessage = 'Terjadi kesalahan saat memproses unvalidasi';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.showValidationMessage(errorMessage);
                        return Promise.reject(errorMessage);
                    });
                },
                allowOutsideClick: function() {
                    return !Swal.isLoading();
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: result.value.message ||
                            'Top up berhasil diunvalidasi. Saldo user telah dikurangi dan mutation dihapus.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        // Reload halaman untuk update status
                        window.location.reload();
                    });
                }
            }).catch(function(error) {
                Swal.fire({
                    title: 'Gagal!',
                    text: error || 'Terjadi kesalahan saat memproses unvalidasi.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
    </script>
@endpush
