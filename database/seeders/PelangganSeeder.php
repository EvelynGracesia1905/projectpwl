<?php

namespace Database\Seeders;

use App\Models\Pelanggan; // Pastikan ini di-import agar tidak error
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menambahkan data contoh pelanggan
        Pelanggan::create([
            'nama_pelanggan' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'nomor_telepon' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta'
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'nomor_telepon' => '08776543210',
            'alamat' => 'Jl. Sudirman No. 5, Bandung'
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nomor_telepon' => '085211223344',
            'alamat' => 'Jl. Gajah Mada No. 22, Surabaya'
        ]);
    }
}