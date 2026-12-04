@extends('layouts.app')
@section('title','Catat Penerimaan')
@section('content')
<h1>Catat Penerimaan Bahan Baku</h1><div class="card"><form method="POST" action="{{ route('penerimaan.store') }}">@csrf
<label>Supplier</label><select name="supplier_id" required><option value="">Pilih supplier</option>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>@endforeach</select>
<label>Tanggal penerimaan</label><input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>
<label>Bahan baku</label><select name="bahan_baku_id" required><option value="">Pilih bahan</option>@foreach($bahan as $b)<option value="{{ $b->id }}">{{ $b->nama_bahan }} ({{ $b->jenis_bahan }})</option>@endforeach</select>
<label>Jumlah ayam (ekor, isi jika ayam hidup)</label><input type="number" name="jumlah_ekor" min="0" value="0">
<label>Berat (kg)</label><input type="number" name="berat_kg" min="0" step="0.01" value="0">
<label>Jumlah satuan (bahan pendukung)</label><input type="number" name="jumlah_satuan" min="0" step="0.01" value="0">
<label>Keterangan</label><textarea name="keterangan"></textarea><button style="margin-top:16px">Simpan Penerimaan</button> <a class="btn btn-secondary" href="{{ route('penerimaan.index') }}">Kembali</a>
</form></div>@endsection
