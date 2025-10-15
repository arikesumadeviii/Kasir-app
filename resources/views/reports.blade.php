@extends('layouts.app')
@section('title','Laporan')
@section('content')
  <div class="card">
    <h1 style="margin:0 0 8px 0">Laporan</h1>
    <p style="color:#475569;margin:0 0 16px 0">Ringkasan laporan. (Demo statis).</p>
    <p><a href="{{ url('/') }}">← Kembali ke Dashboard</a></p>
  </div>
@endsection
