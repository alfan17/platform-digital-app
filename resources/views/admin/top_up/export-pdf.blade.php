<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Top Up</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 11px;
            color: #666;
        }
        .filter-info {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
        .filter-info p {
            margin: 3px 0;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .stat-card {
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }
        .stat-card h3 {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-card p {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4a5568;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        @media print {
            body {
                padding: 10px;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TOP UP</h1>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    @if (!empty($filterInfo))
        <div class="filter-info">
            <h3 style="margin-bottom: 8px; font-size: 12px;">Filter yang Diterapkan:</h3>
            @foreach ($filterInfo as $key => $value)
                <p><strong>{{ $key }}:</strong> {{ $value }}</p>
            @endforeach
        </div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <h3>Total Transaksi</h3>
            <p>{{ $stats['total_transaksi'] }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Nominal Sukses</h3>
            <p>Rp {{ number_format($stats['total_nominal_success'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Pending</h3>
            <p>{{ $stats['total_pending'] }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Expired</h3>
            <p>{{ $stats['total_expired'] }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Transaction ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Method Payment</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
                <th>Expired At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topUps as $index => $topUp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $topUp->transaction_id }}</td>
                    <td>{{ $topUp->user->name ?? '-' }}</td>
                    <td>{{ $topUp->user->email ?? '-' }}</td>
                    <td>Rp {{ number_format($topUp->amount, 0, ',', '.') }}</td>
                    <td>
                        @if ($topUp->methodPayment)
                            {{ $topUp->methodPayment->bank }} - {{ $topUp->methodPayment->owner_name }}
                        @else
                            Cash/Offline
                        @endif
                    </td>
                    <td>{{ $topUp->status_text }}</td>
                    <td>{{ $topUp->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $topUp->expired_at ? $topUp->expired_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Halaman ini dapat dicetak sebagai PDF menggunakan fitur Print to PDF browser</p>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>


