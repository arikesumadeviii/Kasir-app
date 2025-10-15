@extends('layouts.app')
@section('title','Dashboard')
@section('content')
  <div class="card">
    <h1 style="font-size:36px;margin:0 0 8px 0">Dashboard</h1>
    <p style="color:#475569;margin:0 0 16px 0">Semua tampilan inti disajikan di satu halaman untuk demo lokal.</p>
    <div class="grid">
      <a class="tile" href="{{ url('/kasir') }}"><strong>Kasir</strong><br><small>Tampilan kasir (ringkas).</small></a>
      <a class="tile" href="{{ url('/products') }}"><strong>Produk</strong><br><small>Kelola produk.</small></a>
      <a class="tile" href="{{ url('/categories') }}"><strong>Kategori</strong><br><small>Kelola kategori.</small></a>
      <a class="tile" href="{{ url('/reports') }}"><strong>Laporan</strong><br><small>Laporan penjualan.</small></a>
    </div>
  </div>
@endsection
