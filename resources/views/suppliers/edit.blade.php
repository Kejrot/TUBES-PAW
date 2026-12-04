@extends('layouts.app')
@section('title','Edit Supplier')
@section('content')
<h1>Edit Supplier</h1><div class="card"><form method="POST" action="{{ route('suppliers.update',$item) }}">@csrf @method("PUT")
<label>Nama Supplier</label><input name="nama_supplier" value="{{ old("nama_supplier", $item->nama_supplier ?? "") }}" required><label>Alamat</label><textarea name="alamat">{{ old("alamat", $item->alamat ?? "") }}</textarea><label>No. Telepon</label><input name="no_telepon" value="{{ old("no_telepon", $item->no_telepon ?? "") }}" >
<div class="actions" style="margin-top:18px"><button type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('suppliers.index') }}">Kembali</a></div></form></div>
@endsection