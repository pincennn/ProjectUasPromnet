<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Forex Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">FOREX STORE</a>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Kembali</a>
        </div>
    </nav>

    <div class="container">
        <div class="row mt-5">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    @if($product->image)
                        <img src="{{ asset('images/'.$product->image) }}" class="img-fluid rounded">
                    @else
                        <img src="https://via.placeholder.com/500x500?text=No+Image" class="img-fluid rounded">
                    @endif
                </div>
            </div>

            <div class="col-md-7">
                <h1 class="fw-bold">{{ $product->name }}</h1>
                <h2 class="text-primary fw-bold mt-3">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h2>
                
                <p class="mt-4 lead">{{ $product->description }}</p>

                <hr class="my-4">

                <div class="card bg-light border-0 p-3">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST"> @csrf
                        
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="fw-bold">Jumlah Pesan:</label>
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                                <small class="text-muted">Stok Tersedia: {{ $product->stock }}</small>
                            </div>
                            
                            <div class="col-md-6 mt-3 mt-md-0">
                                @if($product->stock > 0)
                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        Masukkan Keranjang
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary btn-lg w-100" disabled>
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>