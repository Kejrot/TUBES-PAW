<?php
namespace Database\Seeders;
use App\Models\User; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $accounts=[
   ['nama'=>'Pemilik','name'=>'Pemilik','username'=>'owner','email'=>'owner@poultrystock.local','role'=>'owner'],
   ['nama'=>'Administrator','name'=>'Administrator','username'=>'admin','email'=>'admin@poultrystock.local','role'=>'admin'],
   ['nama'=>'Staff Produksi','name'=>'Staff Produksi','username'=>'produksi','email'=>'produksi@poultrystock.local','role'=>'produksi'],
  ];
  foreach($accounts as $a){ User::updateOrCreate(['username'=>$a['username']],$a+['password'=>Hash::make('password123')]); }
  $this->call(ProdukSeeder::class);
 }
}
