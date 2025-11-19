<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DataSiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('data_siswa')->insert([
            [
                'nama_lengkap' => 'Ahmad Pratama Putra',
                'nisn' => '123456789012',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2005-06-15',
                'jenis_kelamin' => 'Laki-laki',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta Pusat',
                'jurusan' => 'Ilmu Pengetahuan Alam',
                'image' => null,
                'nama_ayah' => 'Budi Pratama',
                'nama_ibu' => 'Siti Aminah',
                'pekerjaan_ayah' => 'PNS',
                'pekerjaan_ibu' => 'Guru',
                'no_telepon' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza',
                'nisn' => '123456789013',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2005-08-22',
                'jenis_kelamin' => 'Perempuan',
                'agama' => 'Islam',
                'alamat' => 'Jl. Diponegoro No. 25, Bandung',
                'jurusan' => 'Ilmu Pengetahuan Sosial',
                'image' => null,
                'nama_ayah' => 'Agus Santoso',
                'nama_ibu' => 'Dewi Kusuma',
                'pekerjaan_ayah' => 'Wiraswasta',
                'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                'no_telepon' => '085234567891',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'nisn' => '123456789014',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2005-03-10',
                'jenis_kelamin' => 'Laki-laki',
                'agama' => 'Kristen',
                'alamat' => 'Jl. Gubeng No. 18, Surabaya',
                'jurusan' => 'Ilmu Pengetahuan Alam',
                'image' => null,
                'nama_ayah' => 'Slamet Santoso',
                'nama_ibu' => 'Sri Mulyani',
                'pekerjaan_ayah' => 'TNI',
                'pekerjaan_ibu' => 'Dokter',
                'no_telepon' => '082134567892',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Citra Kirana',
                'nisn' => '123456789015',
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '2005-12-05',
                'jenis_kelamin' => 'Perempuan',
                'agama' => 'Islam',
                'alamat' => 'Jl. Pangeran Diponegoro No. 30, Medan',
                'jurusan' => 'Bahasa',
                'image' => null,
                'nama_ayah' => 'Rahmat Hidayat',
                'nama_ibu' => 'Siti Rahayu',
                'pekerjaan_ayah' => 'Polri',
                'pekerjaan_ibu' => 'Perawat',
                'no_telepon' => '081334567893',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Dian Puspita',
                'nisn' => '123456789016',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '2005-01-18',
                'jenis_kelamin' => 'Perempuan',
                'agama' => 'Hindu',
                'alamat' => 'Jl. Solo No. 45, Yogyakarta',
                'jurusan' => 'Ilmu Pengetahuan Sosial',
                'image' => null,
                'nama_ayah' => 'I Made Sudarma',
                'nama_ibu' => 'Kadek Sri Wulandari',
                'pekerjaan_ayah' => 'Pegawai Swasta',
                'pekerjaan_ibu' => 'Pegawai Swasta',
                'no_telepon' => '085334567894',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
