@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('content')

<!-- Search and Filters -->
<div class="flex justify-between items-center mb-6">
    <div class="relative">
        <input type="text" placeholder="Search" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
        </svg>
    </div>
    <div class="flex space-x-2">
        <select class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <option>Day</option>
            <option>Week</option>
            <option>Month</option>
        </select>
        <select class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <option>Week</option>
            <option>Day</option>
            <option>Month</option>
        </select>
        <select class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <option>Month</option>
            <option>Day</option>
            <option>Week</option>
        </select>
    </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="wave-bg-purple rounded-xl p-6 text-white">
        <div class="relative z-10">
            <h3 class="text-3xl font-bold mb-2">Rp. {{ number_format($summaryData['total_revenue'], 0, ',', '.') }}</h3>
            <p class="text-sm opacity-90">Total Pendapatan</p>
        </div>
    </div>
    <div class="wave-bg-red rounded-xl p-6 text-white">
        <div class="relative z-10">
            <h3 class="text-3xl font-bold mb-2">{{ $summaryData['total_orders'] }} pesanan</h3>
            <p class="text-sm opacity-90">Total Pesanan</p>
        </div>
    </div>
    <div class="wave-bg-blue rounded-xl p-6 text-white">
        <div class="relative z-10">
            <h3 class="text-3xl font-bold mb-2">{{ $summaryData['total_customers'] }} pelanggan</h3>
            <p class="text-sm opacity-90">Total Pelanggan</p>
        </div>
    </div>
</div>

<!-- Bar Chart -->
<div class="bg-white rounded-xl p-6 shadow-sm mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Bar Chart with Line Overlays</h3>
    <canvas id="barChart" width="400" height="300"></canvas>
    <div class="mt-4 flex justify-center space-x-6">
        <div class="flex items-center">
            <div class="w-3 h-3 bg-purple-400 rounded mr-2"></div>
            <span class="text-sm text-gray-600">2020</span>
        </div>
        <div class="flex items-center">
            <div class="w-3 h-3 bg-red-400 rounded mr-2"></div>
            <span class="text-sm text-gray-600">2021</span>
        </div>
        <div class="flex items-center">
            <div class="w-3 h-3 bg-blue-400 rounded mr-2"></div>
            <span class="text-sm text-gray-600">2022</span>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
         <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <select class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
            </div>
            <div class="relative">
                <input type="text" placeholder="Search" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Transaksi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($transactions as $index => $transaction)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::parse($transaction['date'])->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction['item_name'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction['quantity'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($transaction['total'], 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data dari controller
        const lineChartData = @json($lineChartData);
        const donutChartData = @json($donutChartData);
        const barChartData = @json($barChartData);

        // Line Chart
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: lineChartData.labels,
                datasets: lineChartData.datasets.map((dataset, index) => ({
                    label: dataset.label,
                    data: dataset.data,
                    borderColor: index === 0 ? 'rgb(139, 92, 246)' : (index === 1 ? 'rgb(239, 68, 68)' : 'rgb(59, 130, 246)'),
                    backgroundColor: index === 0 ? 'rgba(139, 92, 246, 0.1)' : (index === 1 ? 'rgba(239, 68, 68, 0.1)' : 'rgba(59, 130, 246, 0.1)'),
                    tension: 0.4,
                    fill: true
                }))
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 300,
                        ticks: {
                            stepSize: 50
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // Donut Chart
        const donutCtx = document.getElementById('donutChart').getContext('2d');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: donutChartData.labels,
                datasets: [{
                    data: donutChartData.data,
                    backgroundColor: [
                        'rgb(139, 92, 246)',
                        'rgb(239, 68, 68)',
                        'rgb(59, 130, 246)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Bar Chart with Line Overlays
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: barChartData.labels,
                datasets: barChartData.datasets.map((dataset, index) => ({
                    label: dataset.label,
                    data: dataset.data,
                    backgroundColor: index === 0 ? 'rgba(139, 92, 246, 0.6)' : (index === 1 ? 'rgba(239, 68, 68, 0.6)' : 'rgba(59, 130, 246, 0.6)'),
                    borderColor: index === 0 ? 'rgb(139, 92, 246)' : (index === 1 ? 'rgb(239, 68, 68)' : 'rgb(59, 130, 246)'),
                    borderWidth: 1
                }))
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        beginAtZero: true,
                        max: 300,
                        ticks: {
                            stepSize: 50
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            }
        });
</script>
@endpush