@extends('admin.layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Detail Method Payment</h1>
                <div class="flex space-x-2">
                    <a href="{{ route('method-payment.edit', $methodPayment) }}"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                    <a href="{{ route('method-payment.index') }}"
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <div class="flex items-center space-x-4">
                        @if ($methodPayment->logo)
                            <img src="{{ asset('storage/' . $methodPayment->logo) }}" alt="Logo"
                                class="h-16 w-16 rounded-full object-cover">
                        @else
                            <div class="h-16 w-16 bg-gray-200 rounded-full flex items-center justify-center">
                                <span class="text-gray-500 text-sm">No Logo</span>
                            </div>
                        @endif
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $methodPayment->nama_method }}</h2>
                            <p class="text-gray-600">{{ $methodPayment->bank }} </p>
                            @if ($methodPayment->is_active)
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 mt-1">
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 mt-1">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Informasi Dasar -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Dasar</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Bank</dt>
                                    <dd class="text-sm text-gray-900">{{ $methodPayment->bank }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Nama Rekening</dt>
                                    <dd class="text-sm text-gray-900">{{ $methodPayment->owner_name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">No Rekening</dt>
                                    <dd class="text-sm text-gray-900">{{ $methodPayment->no_rekening }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Kode Unik</dt>
                                    <dd class="text-sm text-gray-900">Rp
                                        {{ number_format($methodPayment->kode_unik, 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Informasi Biaya -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Biaya</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Tax</dt>
                                    <dd class="text-sm text-gray-900">Rp
                                        {{ number_format($methodPayment->tax, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                                    <dd class="text-sm text-gray-900">Rp
                                        {{ number_format($methodPayment->fee, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Total Biaya</dt>
                                    <dd class="text-sm text-gray-900 font-semibold">Rp
                                        {{ number_format($methodPayment->tax + $methodPayment->fee, 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    @if ($methodPayment->deskripsi)
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Deskripsi</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $methodPayment->deskripsi }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Konfigurasi -->
                    @if ($methodPayment->config)
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Konfigurasi</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <pre class="text-sm text-gray-700 overflow-x-auto">{{ json_encode($methodPayment->config, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    @endif

                    <!-- Informasi Sistem -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Sistem</h3>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="font-medium text-gray-500">Dibuat</dt>
                                <dd class="text-gray-900">{{ $methodPayment->created_at->format('d M Y, H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Diperbarui</dt>
                                <dd class="text-gray-900">{{ $methodPayment->updated_at->format('d M Y, H:i') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
