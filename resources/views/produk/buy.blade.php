@extends('app')

@section('title', 'Beli Produk')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
  <h2 class="text-center mb-4 fw-bold text-dark">
    <i class="bi bi-cart-check-fill me-2"></i> Beli Produk
  </h2>

  @if(session('error'))
    <div class="alert alert-danger text-center">{{ session('error') }}</div>
  @endif
  @if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
  @endif

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body">
      <h4 class="fw-bold">{{ $produk->nama }}</h4>
      <div class="mb-3">
        <span class="badge bg-primary me-2">Rp{{ number_format($produk->harga,0,',','.') }}</span>
        <span class="badge {{ $produk->stok>0?'bg-success':'bg-secondary' }}">Stok: {{ $produk->stok }}</span>
      </div>
      <p class="text-muted">{{ $produk->deskripsi }}</p>

      <form method="POST" action="{{ route('produk.purchase', $produk->id) }}" class="mb-2">
        @csrf
        <label class="form-label fw-semibold">Jumlah :</label>
        <input type="number" name="quantity" class="form-control mb-3" min="1" max="{{ $produk->stok }}" value="1" required>
        <button type="submit" class="btn btn-success w-100">
          <i class="bi bi-bag-check"></i> Beli Sekarang
        </button>
      </form>

      <form method="POST" action="{{ route('cart.add', $produk->id) }}" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-secondary w-100">
          <i class="bi bi-cart-plus"></i> Keranjang
        </button>
      </form>

      <a href="{{ route('produk.index') }}" class="btn btn-outline-dark w-100">← Kembali</a>
    </div>
  </div>
</div>
@endsection
