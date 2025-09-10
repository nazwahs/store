@extends('app')

@section('title', 'Keranjang Saya')

@section('content')
<div class="container mt-4">
  <h2 class="mb-3 fw-bold text-dark">🛒 Keranjang Saya</h2>
</div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($cart as $id => $item)
        <tr>
          <td class="text-start">{{ $item['nama'] }}</td>
          <td>Rp{{ number_format($item['harga'],0,',','.') }}</td>
          <td>{{ $item['qty'] }}</td>
          <td>Rp{{ number_format($item['harga']*$item['qty'],0,',','.') }}</td>
          <td>
            <form action="{{ route('cart.remove', $id) }}" method="POST">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5">Keranjang kosong.</td>
        </tr>
      @endforelse
    </tbody>

    @if(!empty($cart))
      <tfoot>
        <tr>
          <td colspan="3" class="text-end fw-bold">Grand Total</td>
          <td colspan="2" class="fw-bold">Rp{{ number_format($grandTotal,0,',','.') }}</td>
        </tr>
        <tr>
          <td colspan="5" class="text-end">
            <form action="{{ route('cart.checkout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-success">Beli Sekarang</button>
            </form>
          </td>
        </tr>
      </tfoot>
    @endif
  </table>

  <a href="{{ route('produk.index') }}" class="btn btn-secondary">← Lanjut Belanja</a>
</div>
@endsection
