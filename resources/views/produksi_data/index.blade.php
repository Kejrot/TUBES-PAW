@extends('layouts.app')
@section('title','Data Produksi')
@section('content')
<div class="actions" style="justify-content:space-between"><h1>Data Produksi</h1><a class="btn" href="{{ route('produksi-data.create') }}">Tambah Produksi</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>Kode</th><th>Tanggal</th><th>Target (kg)</th><th>Bahan (kg)</th><th>Hasil (kg)</th><th>Yield</th><th>Catatan</th></tr>@forelse($items as $i)<tr><td>{{ $i->kode_produksi }}</td><td>{{ $i->tanggal }}</td><td>{{ $i->target_produksi_kg }}</td><td>{{ $i->total_bahan_kg }}</td><td>{{ $i->total_hasil_kg }}</td><td>{{ $i->yield_persen }}%</td><td>{{ $i->keterangan ?? '-' }}</td></tr>@empty<tr><td colspan="7">Belum ada data produksi.</td></tr>@endforelse</table></div>{{ $items->links() }}</div>
@endsection
