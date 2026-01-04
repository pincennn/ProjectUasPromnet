<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Forex Edukasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: white;
            padding: 100px 0;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
            background-color: #eee;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">FOREX STORE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex align-items-center">
                    
                    <form action="{{ route('home') }}" method="GET" class="d-flex me-3">
                        <input class="form-control me-2" type="search" name="search" placeholder="Cari barang..." value="{{ request('search') }}">
                        <button class="btn btn-outline-light" type="submit">Cari</button>
                    </form>

                    @if(Auth::check())
                        <span class="text-white me-3 d-none d-lg-block">Halo, {{ Auth::user()->name }}</span>
        
                        <a href="{{ route('cart.index') }}" class="btn btn-primary btn-sm me-2">
                            Keranjang
                        </a>
        
                        <a href="{{ route('transactions.history') }}" class="btn btn-info btn-sm me-2">
                            Riwayat
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm">Daftar</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1>Upgrade Skill Trading Anda</h1>
            <p class="lead">Dapatkan E-Book, Indikator, dan Robot Trading Terbaik di Sini</p>
        </div>
    </header>

    <div class="container my-5">
        
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            @if(request('search'))
                <h3 class="mb-0">Hasil pencarian: "<strong>{{ request('search') }}</strong>"</h3>
                <a href="{{ route('home') }}" class="btn btn-sm btn-secondary">Reset Pencarian</a>
            @else
                <h3 class="mb-0">Produk Unggulan</h3>
            @endif
        </div>
        
        @if($products->isEmpty())
            <div class="text-center py-5">
                <h3 class="text-muted">Produk tidak ditemukan </h3>
                <p>Coba kata kunci lain atau cek ejaan Anda.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-3">Lihat Semua Produk</a>
            </div>
        @else
            <div class="row">
                @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div style="height: 200px; overflow: hidden;">
                            @if($product->image)
                                <img src="{{ asset('images/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 100%; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light text-secondary">
                                    <span>No Image</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            
                            <p class="card-text text-muted small">
                                {{ Str::limit($product->description, 50) }}
                            </p>
                            
                            <div class="mt-auto">
                                <h4 class="text-primary fw-bold">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </h4>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    @if($product->stock > 0)
                                        <span class="badge bg-success">Stok: {{ $product->stock }}</span>
                                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary btn-sm">Beli Sekarang</a>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                        <button class="btn btn-secondary btn-sm" disabled>Habis</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        @endif

    </div>

    <footer class="bg-dark text-white text-center py-3">
        <small>&copy; Forex Store Project. All Rights Reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>