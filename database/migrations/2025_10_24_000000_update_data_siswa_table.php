<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->string('jurusan')->after('alamat'); // Menambahkan kolom jurusan setelah alamat
            $table->string('image')->nullable()->after('jurusan'); // Menambahkan kolom image
            $table->dropColumn('asal_sekolah'); // Menghapus kolom asal_sekolah
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->string('asal_sekolah'); // Mengembalikan kolom asal_sekolah
            $table->dropColumn('jurusan'); // Menghapus kolom jurusan
            $table->dropColumn('image'); // Menghapus kolom image
        });
    }
};