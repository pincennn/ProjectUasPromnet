<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Forex Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">FOREX STORE</a>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Lanjut Belanja</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Keranjang Belanja Anda</h2>

        @if(session('cart'))
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $subtotal = $details['price'] * $details['quantity']; @endphp
                            @php $total += $subtotal; @endphp
                            <tr>
                                <td style="width: 40%">
                                    <div class="d-flex align-items-center">
                                        @if($details['image'])
                                            <img src="{{ asset('images/'.$details['image']) }}" width="60" class="rounded me-3">
                                        @endif
                                        <strong>{{ $details['name'] }}</strong>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                <td>{{ $details['quantity'] }}</td>
                                <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">Total Bayar:</td>
                            <td colspan="2" class="fw-bold fs-5 text-primary">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex justify-content-end mt-3">
                @if(auth()->check())
                    <form action="{{ route('checkout.process') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            Checkout Sekarang 
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-warning btn-lg">Login untuk Checkout</a>
                @endif
                </div>
            </div>
        </div>
        @else
            <div class="alert alert-warning text-center">
                <h4>Keranjang masih kosong</h4>
                <a href="{{ route('home') }}" class="btn btn-primary mt-2">Mulai Belanja</a>
            </div>
        @endif
    </div>

</body>
</html>