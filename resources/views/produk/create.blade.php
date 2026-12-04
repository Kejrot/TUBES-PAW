@extends('layouts.app')
@section('title','Create Produk')
@section('content')
<h1>Create Produk</h1><div class="card"><form method="POST" action="{{ route('produk.store') }}">@csrf 
<label>Nama Produk</label><input name="nama_produk" value="{{ old("nama_produk", $item->nama_produk ?? "") }}" required><label>Kategori</label><input name="kategori" value="{{ old("kategori", $item->kategori ?? "") }}" ><label>Satuan</label><input name="satuan" value="{{ old("satuan", $item->satuan ?? "") }}" required><label>Keterangan</label><textarea name="keterangan">{{ old("keterangan", $item->keterangan ?? "") }}</textarea>
<div class="actions" style="margin-top:18px"><button type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('produk.index') }}">Kembali</a></div></form></div>
@endsection