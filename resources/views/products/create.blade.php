@extends('layouts.app')
@section('title','Tambah Produk')
@section('content')
  <div class="card">
    <h1 style="margin:0 0 12px 0">Tambah Produk</h1>
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
      @include('products._form', ['submitLabel' => 'Simpan'])
    </form>
  </div>
@endsection
