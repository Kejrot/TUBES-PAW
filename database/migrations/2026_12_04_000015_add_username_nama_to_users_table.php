<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', function (Blueprint $table) {
   if (!Schema::hasColumn('users','username')) $table->string('username')->nullable()->unique();
   if (!Schema::hasColumn('users','nama')) $table->string('nama')->nullable();
  });
 }
 public function down(): void {
  Schema::table('users', function (Blueprint $table) {
   if (Schema::hasColumn('users','username')) $table->dropUnique(['username']);
   if (Schema::hasColumn('users','username')) $table->dropColumn('username');
   if (Schema::hasColumn('users','nama')) $table->dropColumn('nama');
  });
 }
};
