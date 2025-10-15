@extends('layouts.app')
@section('title','Kelola Produk')
@section('content')
  <div class="card" style="margin-bottom:16px">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <h1 style="margin:0">Kelola Produk</h1>
      <a class="btn btn-primary" href="{{ route('products.create') }}">+ Tambah Produk</a>
    </div>
    @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
    <form method="GET" action="{{ route('products.index') }}" style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap">
      <input class="input" name="q" value="{{ $q }}" placeholder="Cari nama / SKU / kategori..." style="min-width:260px">
      <button class="btn">Cari</button>
    </form>
  </div>

  <div class="card" style="overflow:auto">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Gambar</th>
          <th>SKU</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th style="text-align:right">Harga</th>
          <th style="text-align:right">Stok</th>
          <th style="text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $i => $p)
          <tr>
            <td>{{ ($products->currentPage()-1)*$products->perPage() + $i + 1 }}</td>
            <td>
              @if($p->image_path)
                <img class="img-thumb" src="{{ asset('storage/'.$p->image_path) }}" alt="">
              @else
                <span class="badge">-</span>
              @endif
            </td>
            <td>{{ $p->sku }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category ?? '-' }}</td>
            <td style="text-align:right">{{ 'Rp ' . number_format($p->price,0,',','.') }}</td>
            <td style="text-align:right">{{ $p->stock }}</td>
            <td style="text-align:center">
              <a class="btn" href="{{ route('products.edit',$p) }}">Edit</a>
              <form action="{{ route('products.destroy',$p) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" style="text-align:center;color:#94a3b8">Belum ada produk.</td></tr>
        @endforelse
      </tbody>
    </table>
    <div style="margin-top:12px">{{ $products->links() }}</div>
  </div>

  <style>
    :root { --bg:#0f172a; --panel:#0b1220; --ink:#e2e8f0; --muted:#94a3b8; --accent:#f59e0b; --danger:#ef4444; --ring:#1f2937;}
    body{background:#0f172a;color:var(--ink)}
    .card{background:#0b1220;border:1px solid #1f2937;border-radius:16px;padding:20px}
    a{color:inherit;text-decoration:none}
    .btn{padding:10px 14px;border:1px solid #1f2937;border-radius:10px;display:inline-block}
    .btn-primary{background:var(--accent);color:#111827;border-color:var(--accent)}
    .btn-danger{background:var(--danger);color:white;border-color:var(--danger)}
    .input{padding:10px 12px;border:1px solid #1f2937;border-radius:10px;background:#0b1220;color:var(--ink)}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{padding:12px;border-top:1px solid #1f2937}
    .table thead th{position:sticky;top:0;background:#0b1220}
    .img-thumb{width:44px;height:44px;object-fit:cover;border-radius:10px;border:1px solid #1f2937;background:#111827}
    .badge{display:inline-block;padding:4px 8px;border-radius:999px;border:1px solid #1f2937;color:var(--muted)}
    .flash{margin:0 0 12px 0;padding:10px 14px;border-radius:10px;border:1px solid #14532d;background:#064e3b;color:#d1fae5}
  </style>
@endsection
