@extends('admin.layouts.app')

@section('title', 'Detail User')
@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Detail User</h1>
            <div class="flex space-x-4">
                <a href="{{ route('users.edit', $user) }}"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit User
                </a>
                <a href="{{ route('users.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Nama Lengkap</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $user->name }}</p>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $user->email }}</p>
                </div>

                <!-- No Telp -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">No. Telepon</label>
                    <p class="text-lg text-gray-900">{{ $user->no_telp ?? '-' }}</p>
                </div>

                <!-- MB ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Member ID</label>
                    <p class="text-lg text-gray-900">{{ $user->mb_id ?? '-' }}</p>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Role</label>
                    <p class="text-lg">
                        @if ($user->role === 'admin')
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                Admin
                            </span>
                            {{-- @elseif($user->role === 'moderator')
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            Moderator
                        </span> --}}
                        @else
                            <span
                                class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                User
                            </span>
                        @endif
                    </p>
                </div>

                <!-- Referral Code -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Referral Code</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $user->referral_code ?? '-' }}</p>
                </div>

                <!-- Created At -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Tanggal Daftar</label>
                    <p class="text-lg text-gray-900">{{ $user->created_at->format('d F Y H:i:s') }}</p>
                </div>

                <!-- Updated At -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Terakhir Update</label>
                    <p class="text-lg text-gray-900">{{ $user->updated_at->format('d F Y H:i:s') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
