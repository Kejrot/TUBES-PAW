<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; use App\Models\{BahanBaku,StokProduk,Produksi,KondisiProduk,Penerimaan,RiwayatAktivitas};
class DashboardController extends Controller {
 public function index(){
  $data=['totalBahanBaku'=>BahanBaku::sum('stok_kg'),'totalEkor'=>BahanBaku::sum('stok_ekor'),'totalProdukJadi'=>StokProduk::sum('jumlah_kg'),'totalProduksi'=>Produksi::count(),'totalProdukBermasalah'=>KondisiProduk::whereIn('status_penanganan',['menunggu','diolah_ulang'])->count(),'penerimaan'=>Penerimaan::count(),'aktivitas'=>RiwayatAktivitas::with('user')->latest('tanggal_aktivitas')->take(8)->get()];
  $role=auth()->user()->role;
  $view=match($role){'owner'=>'owner.dashboard','admin'=>'admin.dashboard',default=>'produksi.dashboard'};
  return view($view,$data);
 }
}
