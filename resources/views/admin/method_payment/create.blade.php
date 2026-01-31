@extends('admin.layouts.app')
@section('title', 'Create Method Payment')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Tambah Method Payment</h1>
                <a href="{{ route('method-payment.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('method-payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Bank -->
                        <div>
                            <label for="bank" class="block text-sm font-medium text-gray-700 mb-2">Bank *</label>
                            <input type="text" id="bank" name="bank" value="{{ old('bank') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>

                        <!-- Nama Bank -->
                        <div>
                            <label for="owner_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Rekening
                                *</label>
                            <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>

                        <!-- No Rekening -->
                        <div>
                            <label for="no_rekening" class="block text-sm font-medium text-gray-700 mb-2">Nomer Rekening /
                                VA
                                *</label>
                            <input type="text" id="no_rekening" name="no_rekening" value="{{ old('no_rekening') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>

                        <!-- Kode Unik -->
                        <div>
                            <label for="kode_unik" class="block text-sm font-medium text-gray-700 mb-2">Kode Unik</label>
                            <input type="number" id="kode_unik" name="kode_unik" value="{{ old('kode_unik', 0) }}"
                                min="0"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Tax -->
                        <div>
                            <label for="tax" class="block text-sm font-medium text-gray-700 mb-2">Tax (Rp) *</label>
                            <input type="number" id="tax" name="tax" value="{{ old('tax', 0) }}" min="0"
                                step="0.01"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>

                        <!-- Fee -->
                        <div>
                            <label for="fee" class="block text-sm font-medium text-gray-700 mb-2">Fee (Rp) *</label>
                            <input type="number" id="fee" name="fee" value="{{ old('fee', 0) }}" min="0"
                                step="0.01"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mt-6">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    </div>

                    <!-- Logo -->
                    <div class="mt-6">
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                        <input type="file" id="logo" name="logo" accept="image/*"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format yang didukung: JPEG, PNG, JPG, GIF. Maksimal 2MB.</p>
                    </div>

                    <!-- Config -->
                    {{-- <div class="mt-6">
                        <label for="config" class="block text-sm font-medium text-gray-700 mb-2">Konfigurasi
                            (JSON)</label>
                        <textarea id="config" name="config" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder='{"key": "value", "setting": "example"}'>{{ old('config') }}</textarea>
                        <p class="text-sm text-gray-500 mt-1">Masukkan konfigurasi tambahan dalam format JSON.</p>
                    </div> --}}

                    <!-- Status -->
                    <div class="mt-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', true) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Aktif</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('method-payment.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
