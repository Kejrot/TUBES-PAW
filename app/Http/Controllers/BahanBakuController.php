<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\BahanBaku; use App\Models\RiwayatAktivitas;
class BahanBakuController extends Controller {
 public function index(){ $items=BahanBaku::latest()->paginate(12); return view('bahan_baku.index',compact('items')); }
 public function create(){ return view('bahan_baku.create'); }
 public function store(Request $r){ $data=$r->validate(['nama_bahan'=>'required|string|max:100',
   'jenis_bahan'=>'required|in:ayam_hidup,pendukung',
   'satuan'=>'required|string|max:20',
   'stok_ekor'=>'nullable|integer|min:0',
   'stok_kg'=>'nullable|numeric|min:0',
   'keterangan'=>'nullable|string']); BahanBaku::create($data); RiwayatAktivitas::create(['user_id'=>auth()->id(),'aktivitas'=>'Menambahkan data BahanBaku']); return redirect()->route('bahan_baku.index')->with('success','Data berhasil ditambahkan.'); }
 public function edit(BahanBaku $item){ return view('bahan_baku.edit',compact('item')); }
 public function update(Request $r,BahanBaku $item){ $data=$r->validate(['nama_bahan'=>'required|string|max:100',
   'jenis_bahan'=>'required|in:ayam_hidup,pendukung',
   'satuan'=>'required|string|max:20',
   'stok_ekor'=>'nullable|integer|min:0',
   'stok_kg'=>'nullable|numeric|min:0',
   'keterangan'=>'nullable|string']); $item->update($data); RiwayatAktivitas::create(['user_id'=>auth()->id(),'aktivitas'=>'Mengubah data BahanBaku']); return redirect()->route('bahan_baku.index')->with('success','Data berhasil diperbarui.'); }
 public function destroy(BahanBaku $item){ $item->delete(); RiwayatAktivitas::create(['user_id'=>auth()->id(),'aktivitas'=>'Menghapus data BahanBaku']); return back()->with('success','Data berhasil dihapus.'); }
}