@extends('layouts.app')
@section('title','Supplier')
@section('content')
<div class="actions" style="justify-content:space-between"><h1>Supplier</h1><a class="btn" href="{{ route('suppliers.create') }}">Tambah Data</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>Nama Supplier</th><th>Alamat</th><th>No. Telepon</th><th>Aksi</th></tr>
@forelse($items as $item)<tr><td>{{ $item->nama_supplier ?? "-" }}</td><td>{{ $item->alamat ?? "-" }}</td><td>{{ $item->no_telepon ?? "-" }}</td><td><div class="actions"><a class="btn btn-secondary" href="{{ route('suppliers.edit',$item) }}">Edit</a><form method="POST" action="{{ route('suppliers.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4">Belum ada data.</td></tr>@endforelse</table></div>{{ $items->links() }}</div>
@endsection