@extends('user.layouts.mobile')

@section('title', 'Upload Screening')
@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white px-4 py-4 shadow-sm sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('user.adsaccount.index') }}" class="mr-3">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                    <h1 class="text-lg font-bold text-gray-900">Upload Screening</h1>
                </div>
            </div>
        </div>

        <!-- Form Upload Screening -->
        <form action="{{ route('user.adsaccount.store', $order->id) }}" method="POST" class="px-4 py-6">
            @csrf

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

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Info Order -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Informasi Order</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Invoice:</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $order->invoice_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Item:</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $order->total_item }} Ads Account</span>
                    </div>
                </div>
            </div>

            <!-- Link Fans Page -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label for="link_fans_page" class="block text-sm font-semibold text-gray-700 mb-2">
                    Link Fans Page
                </label>
                <input type="url" id="link_fans_page" name="link_fans_page"
                    value="{{ old('link_fans_page', $order->screening->link_fans_page ?? '') }}"
                    placeholder="https://facebook.com/your-page"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('link_fans_page') border-red-500 @enderror">
                @error('link_fans_page')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Link Website -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label for="link_website" class="block text-sm font-semibold text-gray-700 mb-2">
                    Link Website
                </label>
                <input type="url" id="link_website" name="link_website"
                    value="{{ old('link_website', $order->screening->link_website ?? '') }}"
                    placeholder="https://yourwebsite.com"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('link_website') border-red-500 @enderror">
                @error('link_website')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Link Google Drive -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label for="link_gdrive" class="block text-sm font-semibold text-gray-700 mb-2">
                    Link Google Drive
                </label>
                <input type="url" id="link_gdrive" name="link_gdrive"
                    value="{{ old('link_gdrive', $order->screening->link_gdrive ?? '') }}"
                    placeholder="https://drive.google.com/..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('link_gdrive') border-red-500 @enderror">
                @error('link_gdrive')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description (Multiple) -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi
                </label>
                <div id="description-container" class="space-y-3">
                    @if (old('description') && is_array(old('description')))
                        @foreach (old('description') as $index => $desc)
                            <div class="description-item flex gap-2">
                                <input type="text" name="description[]" value="{{ $desc }}"
                                    placeholder="Masukkan deskripsi"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                @if ($index > 0)
                                    <button type="button" onclick="removeDescription(this)"
                                        class="px-3 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @elseif($order->screening && $order->screening->description)
                        @foreach ($order->screening->description as $index => $desc)
                            <div class="description-item flex gap-2">
                                <input type="text" name="description[]" value="{{ $desc }}"
                                    placeholder="Masukkan deskripsi"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                @if ($index > 0)
                                    <button type="button" onclick="removeDescription(this)"
                                        class="px-3 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="description-item flex gap-2">
                            <input type="text" name="description[]" placeholder="Masukkan deskripsi"
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addDescription()"
                    class="mt-3 w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    + Tambah Deskripsi
                </button>
            </div>

            <!-- Foto (Multiple URLs) -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Link Foto
                </label>
                <div id="foto-container" class="space-y-3">
                    @if (old('foto') && is_array(old('foto')))
                        @foreach (old('foto') as $index => $foto)
                            <div class="foto-item flex gap-2">
                                <input type="url" name="foto[]" value="{{ $foto }}"
                                    placeholder="https://example.com/image.jpg"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                @if ($index > 0)
                                    <button type="button" onclick="removeFoto(this)"
                                        class="px-3 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @elseif($order->screening && $order->screening->foto)
                        @foreach ($order->screening->foto as $index => $foto)
                            <div class="foto-item flex gap-2">
                                <input type="url" name="foto[]" value="{{ $foto }}"
                                    placeholder="https://example.com/image.jpg"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                @if ($index > 0)
                                    <button type="button" onclick="removeFoto(this)"
                                        class="px-3 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="foto-item flex gap-2">
                            <input type="url" name="foto[]" placeholder="https://example.com/image.jpg"
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addFoto()"
                    class="mt-3 w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    + Tambah Link Foto
                </button>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 rounded-lg transition duration-200 shadow-lg">
                Upload Screening
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function addDescription() {
            const container = document.getElementById('description-container');
            const newItem = document.createElement('div');
            newItem.className = 'description-item flex gap-2';
            newItem.innerHTML = `
                <input type="text" name="description[]" 
                    placeholder="Masukkan deskripsi"
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <button type="button" onclick="removeDescription(this)" 
                    class="px-3 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            `;
            container.appendChild(newItem);
        }

        function removeDescription(button) {
            button.closest('.description-item').remove();
        }

        function addFoto() {
            const container = document.getElementById('foto-container');
            const newItem = document.createElement('div');
            newItem.className = 'foto-item flex gap-2';
            newItem.innerHTML = `
                <input type="url" name="foto[]" 
                    placeholder="https://example.com/image.jpg"
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <button type="button" onclick="removeFoto(this)" 
                    class="px-3 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            `;
            container.appendChild(newItem);
        }

        function removeFoto(button) {
            button.closest('.foto-item').remove();
        }
    </script>
@endpush
