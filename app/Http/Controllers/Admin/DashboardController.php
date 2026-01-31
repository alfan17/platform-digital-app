<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Data untuk summary cards
        $summaryData = [
            'total_revenue' => 500000,
            'total_orders' => 50,
            'total_customers' => 1000
        ];

        // Data untuk line chart (12 bulan)
        $lineChartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'datasets' => [
                [
                    'label' => '2020',
                    'data' => [65, 59, 80, 81, 56, 55, 40, 30, 45, 60, 70, 85]
                ],
                [
                    'label' => '2021',
                    'data' => [28, 48, 40, 19, 86, 27, 90, 60, 75, 50, 40, 65]
                ],
                [
                    'label' => '2022',
                    'data' => [45, 25, 60, 35, 70, 45, 80, 50, 65, 40, 55, 75]
                ]
            ]
        ];

        // Data untuk donut chart
        $donutChartData = [
            'labels' => ['Category A', 'Category B', 'Category C'],
            'data' => [30, 40, 30],
            'total' => 464.58
        ];

        // Data untuk bar chart
        $barChartData = [
            'labels' => ['Product A', 'Product B', 'Product C', 'Product D', 'Product E', 'Product F'],
            'datasets' => [
                [
                    'label' => '2020',
                    'data' => [65, 59, 80, 81, 56, 55]
                ],
                [
                    'label' => '2021',
                    'data' => [28, 48, 40, 19, 86, 27]
                ],
                [
                    'label' => '2022',
                    'data' => [45, 25, 60, 35, 70, 45]
                ]
            ]
        ];

        // Data untuk tabel transaksi (contoh data)
        $transactions = [
            [
                'id' => 1,
                'date' => '2025-01-15',
                'item_name' => 'Produk A',
                'quantity' => 2,
                'total' => 150000
            ],
            [
                'id' => 2,
                'date' => '2025-01-14',
                'item_name' => 'Produk B',
                'quantity' => 1,
                'total' => 75000
            ],
            [
                'id' => 3,
                'date' => '2025-01-13',
                'item_name' => 'Produk C',
                'quantity' => 3,
                'total' => 225000
            ]
        ];

        return view('admin.dashboard', compact(
            'summaryData',
            'lineChartData',
            'donutChartData',
            'barChartData',
            'transactions'
        ));
    }
}
