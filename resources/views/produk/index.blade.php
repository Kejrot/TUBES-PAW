@extends('layouts.app')
@section('title','Produk')
@section('content')
<div class="actions" style="justify-content:space-between"><h1>Produk</h1><a class="btn" href="{{ route('produk.create') }}">Tambah Data</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>Nama Produk</th><th>Kategori</th><th>Satuan</th><th>Keterangan</th><th>Aksi</th></tr>
@forelse($items as $item)<tr><td>{{ $item->nama_produk ?? "-" }}</td><td>{{ $item->kategori ?? "-" }}</td><td>{{ $item->satuan ?? "-" }}</td><td>{{ $item->keterangan ?? "-" }}</td><td><div class="actions"><a class="btn btn-secondary" href="{{ route('produk.edit',$item) }}">Edit</a><form method="POST" action="{{ route('produk.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse</table></div>{{ $items->links() }}</div>
@endsection