@extends('layouts.app')
@section('title','Edit Bahan Baku')
@section('content')
<h1>Edit Bahan Baku</h1><div class="card"><form method="POST" action="{{ route('bahan_baku.update',$item) }}">@csrf @method("PUT")
<label>Nama Bahan</label><input name="nama_bahan" value="{{ old("nama_bahan", $item->nama_bahan ?? "") }}" required><label>Jenis Bahan</label><select name="jenis_bahan" required><option value="pendukung">Pendukung</option><option value="ayam_hidup">Ayam hidup</option></select><label>Satuan</label><input name="satuan" value="{{ old("satuan", $item->satuan ?? "") }}" required><label>Stok (ekor)</label><input name="stok_ekor" value="{{ old("stok_ekor", $item->stok_ekor ?? "") }}" ><label>Stok (kg)</label><input name="stok_kg" value="{{ old("stok_kg", $item->stok_kg ?? "") }}" ><label>Keterangan</label><textarea name="keterangan">{{ old("keterangan", $item->keterangan ?? "") }}</textarea>
<div class="actions" style="margin-top:18px"><button type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('bahan_baku.index') }}">Kembali</a></div></form></div>
@endsection