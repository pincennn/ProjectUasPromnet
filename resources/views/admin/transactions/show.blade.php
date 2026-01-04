@extends('admin.layout')

@section('content')
<div class="container-fluid">
    
    <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary mb-3">&larr; Kembali</a>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Detail Transaksi #{{ $transaction->id }}</h6>
            <span class="badge badge-success">LUNAS</span>
        </div>
        <div class="card-body">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Info Pembeli</h5>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="30%">Nama</td>
                            <td>: <strong>{{ $transaction->user_name }}</strong></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>: {{ $transaction->email }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td>: {{ $transaction->created_at }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <h5>Barang yang Dibeli</h5>
            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total Bayar</th>
                        <th class="text-primary">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>
</div>
@endsection