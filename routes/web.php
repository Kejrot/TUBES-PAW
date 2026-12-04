<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,SupplierController,BahanBakuController,PenerimaanController,ProduksiController,ProdukController,KondisiProdukController,LaporanController};
Route::get('/',fn()=>auth()->check()?redirect()->route('dashboard'):redirect()->route('login'));
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'show'])->name('login');Route::post('/login',[AuthController::class,'login'])->name('login.post');});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::middleware('role:owner,admin')->group(function(){
  foreach ([['suppliers',SupplierController::class],['bahan-baku',BahanBakuController::class],['produk',ProdukController::class]] as [$path,$ctrl]) {
   Route::get("/$path",[$ctrl,'index'])->name(str_replace('-','_',$path).'.index');
   Route::get("/$path/create",[$ctrl,'create'])->name(str_replace('-','_',$path).'.create');
   Route::post("/$path",[$ctrl,'store'])->name(str_replace('-','_',$path).'.store');
   Route::get("/$path/{item}/edit",[$ctrl,'edit'])->name(str_replace('-','_',$path).'.edit');
   Route::put("/$path/{item}",[$ctrl,'update'])->name(str_replace('-','_',$path).'.update');
   Route::delete("/$path/{item}",[$ctrl,'destroy'])->name(str_replace('-','_',$path).'.destroy');
  }
  Route::get('/penerimaan',[PenerimaanController::class,'index'])->name('penerimaan.index');
  Route::get('/penerimaan/create',[PenerimaanController::class,'create'])->name('penerimaan.create');
  Route::post('/penerimaan',[PenerimaanController::class,'store'])->name('penerimaan.store');
  Route::post('/kematian-ayam',[PenerimaanController::class,'kematian'])->name('kematian.store');
 });
 Route::middleware('role:owner,admin,produksi')->group(function(){
  Route::get('/produksi-data',[ProduksiController::class,'index'])->name('produksi-data.index');
  Route::get('/produksi-data/create',[ProduksiController::class,'create'])->name('produksi-data.create');
  Route::post('/produksi-data',[ProduksiController::class,'store'])->name('produksi-data.store');
  Route::get('/kondisi-produk',[KondisiProdukController::class,'index'])->name('kondisi-produk.index');
  Route::get('/kondisi-produk/create',[KondisiProdukController::class,'create'])->name('kondisi-produk.create');
  Route::post('/kondisi-produk',[KondisiProdukController::class,'store'])->name('kondisi-produk.store');
  Route::post('/pengolahan-ulang',[KondisiProdukController::class,'reprocess'])->name('pengolahan-ulang.store');
 });
 Route::middleware('role:owner')->group(function(){Route::get('/laporan',[LaporanController::class,'index'])->name('laporan.index');});
});
