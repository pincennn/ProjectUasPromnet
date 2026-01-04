<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan Forex Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Agar saat diprint background warnanya tetap muncul */
        @media print {
            .badge { border: 1px solid #000; color: #000; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container mt-4">
        <div class="text-center mb-4">
            <h2>FOREX STORE REPORT</h2>
            <p>Laporan Transaksi Penjualan Lengkap</p>
            <p>Tanggal Cetak: {{ date('d F Y') }}</p>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Nama Pembeli</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $index => $trx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>#{{ $trx->id }}</td>
                    <td>{{ $trx->user_name }}</td>
                    <td>{{ $trx->created_at }}</td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Grand Total Pendapatan:</td>
                    <td class="fw-bold">
                        Rp {{ number_format($transactions->sum('total_price'), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
        
        <div class="mt-5 text-end">
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>Admin Forex Store</strong></p>
        </div>
    </div>

</body>
</html>