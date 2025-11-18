<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id_barang' => 1,
                'nama_barang' => 'Pulpen',
                'deskripsi_barang' => 'Pulpen tinta hitam berkualitas.',
                'stok_barang' => 50,
                'harga_barang' => 3000,
                'kategori_id' => 3, // Makanan? atau sesuaikan
            ],
            [
                'id_barang' => 2,
                'nama_barang' => 'Buku Tulis',
                'deskripsi_barang' => 'Buku tulis 40 lembar.',
                'stok_barang' => 100,
                'harga_barang' => 8000,
                'kategori_id' => 2, // Pakaian? atau sesuaikan
            ],
            [
                'id_barang' => 3,
                'nama_barang' => 'Penggaris',
                'deskripsi_barang' => 'Penggaris plastik 30 cm.',
                'stok_barang' => 40,
                'harga_barang' => 4000,
                'kategori_id' => 1, // Elektronik? atau sesuaikan
            ],
        ];

        Barang::insert($data);
    }
}
