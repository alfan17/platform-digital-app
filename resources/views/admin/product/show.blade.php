@extends('admin.layouts.app')

@section('title', 'Detail Product')
@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Detail Product</h1>
            <div class="flex space-x-2">
                <a href="{{ route('product.edit', $product) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('product.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $product->title }}</h2>
                        @if($product->category)
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 mt-1">
                                {{ ucfirst($product->category) }}
                            </span>
                        @endif
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $product->status_badge }}">
                            {{ $product->status_text }}
                        </span>
                        <div class="text-2xl font-bold text-gray-800 mt-2">
                            {{ $product->formatted_price }}
                        </div>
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
                                <dt class="text-sm font-medium text-gray-500">Title</dt>
                                <dd class="text-sm text-gray-900">{{ $product->title }}</dd>
                            </div>
                            @if($product->category)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Category</dt>
                                <dd class="text-sm text-gray-900">{{ ucfirst($product->category) }}</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Price</dt>
                                <dd class="text-sm text-gray-900 font-semibold">{{ $product->formatted_price }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="text-sm">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $product->status_badge }}">
                                        {{ $product->status_text }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Informasi Durasi -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Durasi</h3>
                        <dl class="space-y-3">
                            @if($product->duration && $product->type_duration)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                                <dd class="text-sm text-gray-900">{{ $product->duration }} {{ $product->type_duration }}</dd>
                            </div>
                            @else
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                                <dd class="text-sm text-gray-500">Tidak ditentukan</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Created At</dt>
                                <dd class="text-sm text-gray-900">{{ $product->created_at->format('d M Y, H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                                <dd class="text-sm text-gray-900">{{ $product->updated_at->format('d M Y, H:i') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Description -->
                @if($product->description)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Description</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $product->description }}</p>
                    </div>
                </div>
                @endif

                <!-- Status Information -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">Current Status</div>
                            <div class="mt-1">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $product->status_badge }}">
                                    {{ $product->status_text }}
                                </span>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">Price</div>
                            <div class="mt-1 text-lg font-semibold text-gray-900">{{ $product->formatted_price }}</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">Duration</div>
                            <div class="mt-1 text-lg font-semibold text-gray-900">
                                @if($product->duration && $product->type_duration)
                                    {{ $product->duration }} {{ $product->type_duration }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

