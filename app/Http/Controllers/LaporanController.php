<?php
namespace App\Http\Controllers;
use App\Models\{Produksi,StokProduk,BahanBaku,KondisiProduk,RiwayatAktivitas};
class LaporanController extends Controller {
 public function index(){ $produksi=Produksi::latest()->paginate(15,['*'],'produksi_page'); $stok=StokProduk::latest()->get(); $bahan=BahanBaku::all(); $kondisi=KondisiProduk::latest()->get(); $aktivitas=RiwayatAktivitas::latest('tanggal_aktivitas')->take(50)->get(); return view('laporan.index',compact('produksi','stok','bahan','kondisi','aktivitas')); }
}
