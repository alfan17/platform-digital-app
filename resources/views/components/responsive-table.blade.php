@props([
    'emptyMessage' => 'Tidak ada data.',
    'colspan' => 7,
])

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <!-- Desktop Table View -->
    <div class="overflow-x-auto hidden md:block">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                {{ $headers }}
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                {{ $body }}
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden divide-y divide-gray-200">
        {{ $mobileBody }}
    </div>
</div>
