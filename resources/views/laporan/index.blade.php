@extends('layouts.app')
@section('title','Laporan Stok dan Produksi')
@section('content')
<h1>Laporan Stok dan Produksi</h1>
<div class="card"><h2>Stok Bahan Baku</h2><div class="table-wrap"><table><tr><th>Nama</th><th>Jenis</th><th>Stok ekor</th><th>Stok kg</th></tr>@foreach($bahan as $b)<tr><td>{{ $b->nama_bahan }}</td><td>{{ $b->jenis_bahan }}</td><td>{{ $b->stok_ekor }}</td><td>{{ $b->stok_kg }}</td></tr>@endforeach</table></div></div>
<div class="card"><h2>Stok Produk Jadi</h2><div class="table-wrap"><table><tr><th>Produk ID</th><th>Kualitas</th><th>Jumlah (kg)</th></tr>@forelse($stok as $s)<tr><td>{{ $s->produk_id }}</td><td>{{ $s->kualitas }}</td><td>{{ $s->jumlah_kg }}</td></tr>@empty<tr><td colspan="3">Belum ada stok.</td></tr>@endforelse</table></div></div>
<div class="card"><h2>Laporan Produksi</h2><div class="table-wrap"><table><tr><th>Kode</th><th>Tanggal</th><th>Target kg</th><th>Bahan kg</th><th>Hasil kg</th><th>Yield</th></tr>@foreach($produksi as $p)<tr><td>{{ $p->kode_produksi }}</td><td>{{ $p->tanggal }}</td><td>{{ $p->target_produksi_kg }}</td><td>{{ $p->total_bahan_kg }}</td><td>{{ $p->total_hasil_kg }}</td><td>{{ $p->yield_persen }}%</td></tr>@endforeach</table></div>{{ $produksi->links() }}</div>
<div class="card"><h2>Riwayat Aktivitas Pengguna</h2><div class="table-wrap"><table><tr><th>Waktu</th><th>User ID</th><th>Aktivitas</th></tr>@forelse($aktivitas as $a)<tr><td>{{ $a->tanggal_aktivitas }}</td><td>{{ $a->user_id ?? '-' }}</td><td>{{ $a->aktivitas }}</td></tr>@empty<tr><td colspan="3">Belum ada aktivitas.</td></tr>@endforelse</table></div></div>
@endsection
