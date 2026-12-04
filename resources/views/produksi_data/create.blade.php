@extends('layouts.app')
@section('title','Tambah Produksi')
@section('content')
<h1>Catat Produksi dan Hasil Potongan Ayam</h1><div class="card"><form method="POST" action="{{ route('produksi-data.store') }}">@csrf
<label>Tanggal produksi</label><input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>
<label>Bahan baku yang digunakan</label><select name="bahan_baku_id" required><option value="">Pilih bahan baku</option>@foreach($bahan as $b)<option value="{{ $b->id }}">{{ $b->nama_bahan }} — stok {{ $b->stok_kg }} kg</option>@endforeach</select>
<label>Berat bahan digunakan (kg)</label><input type="number" name="berat_bahan_kg" min="0.01" step="0.01" required>
<label>Produk hasil potongan</label><select name="produk_id" required><option value="">Pilih produk</option>@foreach($produk as $p)<option value="{{ $p->id }}">{{ $p->nama_produk }}</option>@endforeach</select>
<label>Berat hasil potongan (kg)</label><input type="number" name="berat_hasil_kg" min="0.01" step="0.01" required>
<label>Target produksi (kg)</label><input type="number" name="target_produksi_kg" min="0" step="0.01" value="0">
<label>Keterangan</label><textarea name="keterangan"></textarea><button style="margin-top:16px">Simpan Produksi</button> <a class="btn btn-secondary" href="{{ route('produksi-data.index') }}">Kembali</a>
</form></div>@endsection
