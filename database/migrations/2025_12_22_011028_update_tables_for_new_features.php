<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nickname')->nullable(); // Menambah nickname
            // Kolom photo biasanya sudah ada jika Anda menggunakan starter kit, 
            // jika belum: $table->string('photo')->nullable();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->after('name'); // Kategori sebagai teks langsung
            $table->dropForeign(['category_id']); // Hapus relasi lama
            $table->dropColumn('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
