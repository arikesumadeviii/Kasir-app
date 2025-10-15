@extends('layouts.app')
@section('title','Edit Produk')
@section('content')
  <div class="card">
    <h1 style="margin:0 0 12px 0">Edit Produk</h1>
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
      @method('PUT')
      @include('products._form', ['submitLabel' => 'Update'])
    </form>
  </div>
@endsection
