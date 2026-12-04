@extends('layouts.app')
@section('title','Bahan Baku')
@section('content')
<div class="actions" style="justify-content:space-between"><h1>Bahan Baku</h1><a class="btn" href="{{ route('bahan_baku.create') }}">Tambah Data</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>Nama Bahan</th><th>Jenis Bahan</th><th>Satuan</th><th>Stok (ekor)</th><th>Stok (kg)</th><th>Keterangan</th><th>Aksi</th></tr>
@forelse($items as $item)<tr><td>{{ $item->nama_bahan ?? "-" }}</td><td>{{ $item->jenis_bahan ?? "-" }}</td><td>{{ $item->satuan ?? "-" }}</td><td>{{ $item->stok_ekor ?? "-" }}</td><td>{{ $item->stok_kg ?? "-" }}</td><td>{{ $item->keterangan ?? "-" }}</td><td><div class="actions"><a class="btn btn-secondary" href="{{ route('bahan_baku.edit',$item) }}">Edit</a><form method="POST" action="{{ route('bahan_baku.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td></tr>@empty<tr><td colspan="7">Belum ada data.</td></tr>@endforelse</table></div>{{ $items->links() }}</div>
@endsection