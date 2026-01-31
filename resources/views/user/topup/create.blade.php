@extends('user.layouts.mobile')

@section('title', 'Top Up')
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
                    <h1 class="text-lg font-bold text-gray-900">Tambah Top Up</h1>
                </div>
            </div>
        </div>

        <!-- Form Top Up -->
        <form action="{{ route('user.topup.store') }}" method="POST" class="px-4 py-6">
            @csrf

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Nominal Input -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nominal Top Up
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-semibold">Rp</span>
                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}"
                        placeholder="Masukkan nominal" min="10000" step="1000" required
                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none @error('amount') border-red-500 @enderror">
                </div>
                @error('amount')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Minimal nominal: Rp 10.000</p>
            </div>

            <!-- Quick Amount Buttons -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nominal Cepat
                </label>
                <div class="grid grid-cols-3 gap-2" id="quick-amount-buttons">
                    <button type="button" onclick="setAmount(50000)" data-amount="50000"
                        class="quick-amount-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition">
                        Rp 50K
                    </button>
                    <button type="button" onclick="setAmount(100000)" data-amount="100000"
                        class="quick-amount-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition">
                        Rp 100K
                    </button>
                    <button type="button" onclick="setAmount(250000)" data-amount="250000"
                        class="quick-amount-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition">
                        Rp 250K
                    </button>
                    <button type="button" onclick="setAmount(500000)" data-amount="500000"
                        class="quick-amount-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition">
                        Rp 500K
                    </button>
                    <button type="button" onclick="setAmount(1000000)" data-amount="1000000"
                        class="quick-amount-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition">
                        Rp 1JT
                    </button>
                    <button type="button" onclick="setAmount(2500000)" data-amount="2500000"
                        class="quick-amount-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition">
                        Rp 2.5JT
                    </button>
                </div>
            </div>

            <!-- Method Payment Selection -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <label for="method_payment_id" class="block text-sm font-semibold text-gray-700 mb-3">
                    Pilih Metode Pembayaran
                </label>
                <div class="space-y-2">
                    @forelse ($methodPayments as $method)
                        <label
                            class="flex items-center p-3 border-2 rounded-lg cursor-pointer transition hover:bg-gray-50 @error('method_payment_id') border-red-500 @else border-gray-200 @enderror payment-method-option"
                            data-fee="{{ $method->fee ?? 0 }}" data-tax="{{ $method->tax ?? 0 }}"
                            data-kodeunik="{{ $method->kode_unik ?? 0 }}">

                            <input type="radio" name="method_payment_id" value="{{ $method->id }}"
                                class="w-4 h-4 text-purple-600 focus:ring-purple-500 border-gray-300" required
                                {{ old('method_payment_id') == $method->id ? 'checked' : '' }}>
                            <div class="ml-3 flex-1">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        @if ($method->logo)
                                            <img src="{{ asset('storage/' . $method->logo) }}"
                                                alt="{{ $method->nama_bank ?? $method->bank }}" class="w-8 h-8 mr-2">
                                        @else
                                            <div
                                                class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-2">
                                                <span
                                                    class="text-xs font-bold text-purple-600">{{ substr($method->nama_bank ?? ($method->bank ?? 'BANK'), 0, 2) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $method->nama_bank ?? ($method->bank ?? 'Bank') }}
                                            </p>

                                        </div>
                                    </div>
                                    {{-- <div class="text-right">
                                        @if ($method->fee > 0 || $method->tax > 0)
                                            <p class="text-xs text-gray-600">
                                                @if ($method->fee > 0)
                                                    Fee: Rp {{ number_format($method->fee, 0, ',', '.') }}
                                                @endif
                                                @if ($method->tax > 0)
                                                    @if ($method->fee > 0)
                                                        +
                                                    @endif
                                                    Tax:
                                                    {{ $method->tax < 100 ? $method->tax . '%' : 'Rp ' . number_format($method->tax, 0, ',', '.') }}
                                                @endif
                                            </p>
                                        @endif
                                    </div> --}}
                                </div>
                            </div>
                        </label>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-gray-500">Tidak ada metode pembayaran yang tersedia</p>
                        </div>
                    @endforelse
                </div>
                @error('method_payment_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Summary -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Ringkasan</h3>
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Nominal Top Up:</span>
                        <span class="font-semibold text-gray-900" id="summary-amount">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Biaya Admin:</span>
                        <span class="font-semibold text-gray-900" id="summary-fee">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Pajak:</span>
                        <span class="font-semibold text-gray-900" id="summary-tax">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Kode Unik:</span>
                        <span class="font-semibold text-gray-900" id="summary-kode-unik">Rp 0</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-900">Total Pembayaran:</span>
                            <span class="font-bold text-lg text-blue-600" id="summary-total">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 rounded-lg transition duration-200 shadow-lg">
                Buat Top Up
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Set amount function
        function setAmount(amount) {
            document.getElementById('amount').value = amount;

            // Remove selected class from all buttons
            document.querySelectorAll('.quick-amount-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white', 'border-blue-600', 'border-2');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'border-0');
            });

            // Add selected class to clicked button
            const clickedButton = document.querySelector(`[data-amount="${amount}"]`);
            if (clickedButton) {
                clickedButton.classList.remove('bg-gray-100', 'text-gray-700', 'border-0');
                clickedButton.classList.add('bg-blue-600', 'text-white', 'border-blue-600', 'border-2');
            }

            calculateSummary();
        }

        // Check if input value matches any quick amount button when user types manually
        function checkQuickAmountMatch() {
            const amountInput = document.getElementById('amount');
            const amount = parseFloat(amountInput.value) || 0;

            // Remove selected class from all buttons
            document.querySelectorAll('.quick-amount-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white', 'border-blue-600', 'border-2');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'border-0');
            });

            // Check if input matches any quick amount
            const matchedButton = document.querySelector(`[data-amount="${amount}"]`);
            if (matchedButton) {
                matchedButton.classList.remove('bg-gray-100', 'text-gray-700', 'border-0');
                matchedButton.classList.add('bg-blue-600', 'text-white', 'border-blue-600', 'border-2');
            }
        }

        // Calculate summary
        function calculateSummary() {
            const amountInput = document.getElementById('amount');
            const amount = parseFloat(amountInput.value) || 0;

            // Get selected payment method
            const selectedMethod = document.querySelector('input[name="method_payment_id"]:checked');
            let fee = 0;
            let tax = 0;
            let kodeUnik = 0;
            let totalAmount = 0;

            if (selectedMethod) {
                const option = selectedMethod.closest('.payment-method-option');
                fee = parseFloat(option.dataset.fee) || 0;
                tax = parseFloat(option.dataset.tax) || 0;
                kodeUnik = parseFloat(option.dataset.kodeunik) || 0;
                // If tax is percentage (< 100), calculate from amount
                // let taxAmount = 0;
                // if (tax > 0 && tax < 100) {
                //     taxAmount = amount * tax / 100;
                // } else if (tax >= 100) {
                //     taxAmount = tax;
                // }
                totalAmount = amount + fee + tax + kodeUnik;

                // Update summary
                document.getElementById('summary-amount').textContent = formatCurrency(amount);
                document.getElementById('summary-fee').textContent = formatCurrency(fee);
                document.getElementById('summary-tax').textContent = formatCurrency(tax);
                document.getElementById('summary-kode-unik').textContent = formatCurrency(kodeUnik);
                document.getElementById('summary-total').textContent = formatCurrency(totalAmount);
            } else {
                document.getElementById('summary-amount').textContent = formatCurrency(amount);
                document.getElementById('summary-fee').textContent = formatCurrency(0);
                document.getElementById('summary-tax').textContent = formatCurrency(0);
                document.getElementById('summary-kode-unik').textContent = formatCurrency(0);
                document.getElementById('summary-total').textContent = formatCurrency(0);
            }
        }

        // Format currency
        function formatCurrency(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        // Event listeners
        document.getElementById('amount').addEventListener('input', function() {
            calculateSummary();
            checkQuickAmountMatch();
        });
        document.querySelectorAll('input[name="method_payment_id"]').forEach(radio => {
            radio.addEventListener('change', calculateSummary);
        });

        // Initial calculation
        calculateSummary();
        checkQuickAmountMatch();
    </script>
@endpush
