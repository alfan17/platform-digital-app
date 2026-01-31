@extends('admin.layouts.app')

@section('title', 'Edit Top Up')
@section('content')
    <div class="max-w-full px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Edit Top Up</h1>
            <div class="flex space-x-2">
                <a href="{{ route('top-up.show', $topUp) }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Lihat Detail
                </a>
                <a href="{{ route('top-up.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>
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

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('top-up.update', $topUp) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- User -->
                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User *</label>
                        {{-- <select name="user_id" id="user_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $topUp->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select> --}}
                        <input type="hidden" name="user_id" id="user_id" value="{{ $topUp->user_id }}">
                        <input type="text"value="{{ $topUp->user->name }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="User" readonly>
                    </div>

                    <!-- Amount -->
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Top Up *</label>
                        <input type="number" name="amount" id="amount" value="{{ old('amount', $topUp->amount) }}"
                            required min="1000" step="1000"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan jumlah top up">
                    </div>

                    <!-- Method Payment -->
                    <div>
                        <label for="method_payment_id" class="block text-sm font-medium text-gray-700 mb-2">Method
                            Payment</label>
                        <select name="method_payment_id" id="method_payment_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Method Payment</option>
                            @foreach ($methodPayments as $method)
                                <option value="{{ $method->id }}"
                                    {{ old('method_payment_id', $topUp->method_payment_id) == $method->id ? 'selected' : '' }}>
                                    {{ $method->bank }} - {{ $method->owner_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Payment Status -->
                    <div>
                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran
                            *</label>
                        <select name="payment_status" id="payment_status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Status</option>
                            <option value="pending"
                                {{ old('payment_status', $topUp->payment_status) == 'pending' ? 'selected' : '' }}>
                                Menunggu</option>
                            <option value="success"
                                {{ old('payment_status', $topUp->payment_status) == 'success' ? 'selected' : '' }}>Berhasil
                            </option>
                            <option value="expired"
                                {{ old('payment_status', $topUp->payment_status) == 'expired' ? 'selected' : '' }}>Expired
                            </option>
                        </select>
                    </div>

                    <!-- Expired At -->
                    <div>
                        <label for="expired_at" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Expired</label>
                        <input type="datetime-local" name="expired_at" id="expired_at"
                            value="{{ old('expired_at', $topUp->expired_at ? $topUp->expired_at->format('Y-m-d\TH:i') : '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Processed At -->
                    {{-- <div>
                        <label for="processed_at" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                            Diproses</label>
                        <input type="datetime-local" name="processed_at" id="processed_at"
                            value="{{ old('processed_at', $topUp->processed_at ? $topUp->processed_at->format('Y-m-d\TH:i') : '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div> --}}

                    <!-- Completed At -->
                    {{-- <div>
                        <label for="completed_at" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                            Selesai</label>
                        <input type="datetime-local" name="completed_at" id="completed_at"
                            value="{{ old('completed_at', $topUp->completed_at ? $topUp->completed_at->format('Y-m-d\TH:i') : '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div> --}}

                    <!-- Processed By -->
                    {{-- <div>
                    <label for="processed_by" class="block text-sm font-medium text-gray-700 mb-2">Diproses Oleh</label>
                    <select name="processed_by" id="processed_by" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Admin</option>
                        @foreach ($users->where('role', '1') as $admin)
                            <option value="{{ $admin->id }}" {{ (old('processed_by', $topUp->processed_by) == $admin->id) ? 'selected' : '' }}>
                                {{ $admin->name }} ({{ $admin->email }})
                            </option>
                        @endforeach
                    </select>
                </div> --}}

                    <!-- IP Address -->
                    {{-- <div>
                    <label for="ip_address" class="block text-sm font-medium text-gray-700 mb-2">IP Address</label>
                    <input type="text" name="ip_address" id="ip_address" value="{{ old('ip_address', $topUp->ip_address) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="IP Address">
                </div> --}}
                </div>

                <!-- Admin Notes -->
                {{-- <div class="mt-6">
                    <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                    <textarea name="admin_notes" id="admin_notes" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan catatan admin">{{ old('admin_notes', $topUp->admin_notes) }}</textarea>
                </div> --}}

                <!-- Submit Button -->
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Top Up
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
