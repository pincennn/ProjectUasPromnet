@extends('admin.layout')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Produk Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 
                
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Stok Awal</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>Gambar Produk</label>
                    <input type="file" name="image" class="form-control-file" required>
                    <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
            </form>

        </div>
    </div>

</div>
@endsection