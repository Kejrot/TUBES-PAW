@extends('layouts.app')
@section('title','Dashboard Produksi')
@section('content')
<h1>Dashboard Produksi</h1><p class="muted">Ringkasan persediaan dan aktivitas PoultryStock.</p>
<div class="grid">
<div class="card"><div class="muted">Stok bahan baku (kg)</div><h2>{{ number_format($totalBahanBaku ?? 0,2,',','.') }}</h2></div>
<div class="card"><div class="muted">Ayam hidup (ekor)</div><h2>{{ number_format($totalEkor ?? 0) }}</h2></div>
<div class="card"><div class="muted">Stok produk jadi (kg)</div><h2>{{ number_format($totalProdukJadi ?? 0,2,',','.') }}</h2></div>
<div class="card"><div class="muted">Produksi tercatat</div><h2>{{ $totalProduksi ?? 0 }}</h2></div>
</div>
@endsection