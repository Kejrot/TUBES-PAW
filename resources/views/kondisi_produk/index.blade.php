@extends('layouts.app')
@section('title','Kondisi Produk')
@section('content')
<div class="actions" style="justify-content:space-between"><h1>Produk Rusak / Menurun Kualitas</h1><a class="btn" href="{{ route('kondisi-produk.create') }}">Catat Kondisi</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>Hasil Produksi ID</th><th>Berat (kg)</th><th>Kondisi</th><th>Alasan</th><th>Status penanganan</th><th>Tanggal</th></tr>@forelse($items as $i)<tr><td>{{ $i->hasil_produksi_id }}</td><td>{{ $i->berat_produk_kg }}</td><td>{{ $i->kondisi }}</td><td>{{ $i->alasan ?? '-' }}</td><td>{{ $i->status_penanganan }}</td><td>{{ $i->tanggal_catat }}</td></tr>@empty<tr><td colspan="6">Belum ada data.</td></tr>@endforelse</table></div>{{ $items->links() }}</div>
<div class="card"><h2>Catat Pengolahan Ulang</h2><form method="POST" action="{{ route('pengolahan-ulang.store') }}">@csrf
<label>Produk bermasalah</label><select name="kondisi_produk_id" required><option value="">Pilih data kondisi</option>@foreach($items as $i)@if($i->status_penanganan==='menunggu')<option value="{{ $i->id }}">ID {{ $i->id }} — {{ $i->kondisi }} — {{ $i->berat_produk_kg }} kg</option>@endif @endforeach</select>
<label>Produk tujuan hasil olah ulang</label><select name="produk_tujuan_id" required><option value="">Pilih produk</option>@foreach($produk as $p)<option value="{{ $p->id }}">{{ $p->nama_produk }}</option>@endforeach</select>
<label>Berat hasil olah ulang (kg)</label><input type="number" name="berat_hasil_ulang_kg" min="0.01" step="0.01" required>
<label>Tanggal</label><input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required><label>Keterangan</label><textarea name="keterangan"></textarea><button style="margin-top:14px">Simpan Pengolahan Ulang</button></form></div>
@endsection
