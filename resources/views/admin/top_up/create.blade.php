@extends('admin.layouts.app')

@section('title', 'Tambah Top Up')
@section('content')
<div class="max-w-full px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Tambah Top Up</h1>
        <a href="{{ route('top-up.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('top-up.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- User -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User *</label>
                    <select name="user_id" id="user_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih User</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Amount -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Top Up *</label>
                    <input type="number" name="amount" id="amount" value="{{ old('amount') }}" required min="1000" step="1000"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Masukkan jumlah top up">
                </div>

                <!-- Method Payment -->
                <div>
                    <label for="method_payment_id" class="block text-sm font-medium text-gray-700 mb-2">Method Payment</label>
                    <select name="method_payment_id" id="method_payment_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Method Payment</option>
                        @foreach($methodPayments as $method)
                            <option value="{{ $method->id }}" {{ old('method_payment_id') == $method->id ? 'selected' : '' }}>
                                {{ $method->bank }} - {{ $method->nama_bank }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Payment Status -->
                <div>
                    <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran *</label>
                    <select name="payment_status" id="payment_status" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Status</option>
                        <option value="pending" {{ old('payment_status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Berhasil</option>
                        <option value="failed" {{ old('payment_status') == 'failed' ? 'selected' : '' }}>Gagal</option>
                        <option value="refunded" {{ old('payment_status') == 'refunded' ? 'selected' : '' }}>Refund</option>
                    </select>
                </div>

                <!-- Expired At -->
                <div>
                    <label for="expired_at" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Expired</label>
                    <input type="datetime-local" name="expired_at" id="expired_at" value="{{ old('expired_at') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- IP Address -->
                <div>
                    <label for="ip_address" class="block text-sm font-medium text-gray-700 mb-2">IP Address</label>
                    <input type="text" name="ip_address" id="ip_address" value="{{ old('ip_address', request()->ip()) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="IP Address">
                </div>
            </div>

            <!-- Admin Notes -->
            <div class="mt-6">
                <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                <textarea name="admin_notes" id="admin_notes" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Masukkan catatan admin">{{ old('admin_notes') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan Top Up
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
