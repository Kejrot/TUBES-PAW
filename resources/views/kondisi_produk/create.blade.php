@extends('layouts.app')
@section('title','Catat Kondisi Produk')
@section('content')
<h1>Catat Produk Rusak atau Menurun Kualitas</h1><div class="card"><form method="POST" action="{{ route('kondisi-produk.store') }}">@csrf
<label>Hasil produksi</label><select name="hasil_produksi_id" required><option value="">Pilih hasil produksi</option>@foreach($hasil as $h)<option value="{{ $h->id }}">ID {{ $h->id }} — Produk ID {{ $h->produk_id }} — {{ $h->berat_hasil_kg }} kg</option>@endforeach</select>
<label>Berat produk bermasalah (kg)</label><input type="number" name="berat_produk_kg" min="0.01" step="0.01" required>
<label>Kondisi</label><select name="kondisi" required><option value="rusak">Rusak</option><option value="menurun">Menurun kualitas</option></select>
<label>Alasan</label><textarea name="alasan"></textarea><label>Tanggal dicatat</label><input type="date" name="tanggal_catat" value="{{ date('Y-m-d') }}" required>
<button style="margin-top:16px">Simpan</button> <a class="btn btn-secondary" href="{{ route('kondisi-produk.index') }}">Kembali</a></form></div>
@endsection
