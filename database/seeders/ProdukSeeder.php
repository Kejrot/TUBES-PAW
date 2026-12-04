<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use Illuminate\Support\Facades\DB;
class ProdukSeeder extends Seeder {
 public function run(): void {
  foreach([
   ['nama_produk'=>'Ayam Utuh','kategori'=>'Utuh','satuan'=>'kg'],
   ['nama_produk'=>'Dada Ayam','kategori'=>'Potongan','satuan'=>'kg'],
   ['nama_produk'=>'Paha Ayam','kategori'=>'Potongan','satuan'=>'kg'],
   ['nama_produk'=>'Sayap Ayam','kategori'=>'Potongan','satuan'=>'kg'],
   ['nama_produk'=>'Ceker Ayam','kategori'=>'Potongan','satuan'=>'kg'],
   ['nama_produk'=>'Kepala Ayam','kategori'=>'Potongan','satuan'=>'kg'],
  ] as $produk) DB::table('produk')->updateOrInsert(['nama_produk'=>$produk['nama_produk']],$produk);
 }
}
