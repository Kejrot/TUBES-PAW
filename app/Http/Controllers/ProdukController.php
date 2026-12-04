<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\Produk; use App\Models\RiwayatAktivitas;
class ProdukController extends Controller {
 public function index(){ $items=Produk::latest()->paginate(12); return view('produk.index',compact('items')); }
 public function create(){ return view('produk.create'); }
 public function store(Request $r){ $data=$r->validate(['nama_produk'=>'required|string|max:100',
   'kategori'=>'nullable|string|max:50',
   'satuan'=>'required|string|max:20',
   'keterangan'=>'nullable|string']); Produk::create($data); RiwayatAktivitas::create(['user_id'=>auth()->id(),'aktivitas'=>'Menambahkan data Produk']); return redirect()->route('produk.index')->with('success','Data berhasil ditambahkan.'); }
 public function edit(Produk $item){ return view('produk.edit',compact('item')); }
 public function update(Request $r,Produk $item){ $data=$r->validate(['nama_produk'=>'required|string|max:100',
   'kategori'=>'nullable|string|max:50',
   'satuan'=>'required|string|max:20',
   'keterangan'=>'nullable|string']); $item->update($data); RiwayatAktivitas::create(['user_id'=>auth()->id(),'aktivitas'=>'Mengubah data Produk']); return redirect()->route('produk.index')->with('success','Data berhasil diperbarui.'); }
 public function destroy(Produk $item){ $item->delete(); RiwayatAktivitas::create(['user_id'=>auth()->id(),'aktivitas'=>'Menghapus data Produk']); return back()->with('success','Data berhasil dihapus.'); }
}