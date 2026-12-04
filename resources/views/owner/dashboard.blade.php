@extends('layouts.app')
@section('title','Dashboard Owner')
@section('content')
<h1>Dashboard Owner</h1><p class="muted">Ringkasan persediaan, produksi, dan kondisi produk.</p>
<div class="grid">
<div class="card"><div class="muted">Stok bahan baku (kg)</div><h2>{{ number_format($totalBahanBaku ?? 0,2,',','.') }}</h2></div>
<div class="card"><div class="muted">Ayam hidup (ekor)</div><h2>{{ number_format($totalEkor ?? 0) }}</h2></div>
<div class="card"><div class="muted">Stok produk jadi (kg)</div><h2>{{ number_format($totalProdukJadi ?? 0,2,',','.') }}</h2></div>
<div class="card"><div class="muted">Produksi tercatat</div><h2>{{ $totalProduksi ?? 0 }}</h2></div>
<div class="card"><div class="muted">Produk bermasalah</div><h2>{{ $totalProdukBermasalah ?? 0 }}</h2></div>
</div><div class="card"><h2>Aktivitas terbaru</h2><div class="table-wrap"><table><tr><th>Waktu</th><th>Pengguna ID</th><th>Aktivitas</th></tr>@forelse($aktivitas as $a)<tr><td>{{ $a->tanggal_aktivitas }}</td><td>{{ $a->user_id ?? '-' }}</td><td>{{ $a->aktivitas }}</td></tr>@empty<tr><td colspan="3">Belum ada aktivitas.</td></tr>@endforelse</table></div></div>
@endsection
