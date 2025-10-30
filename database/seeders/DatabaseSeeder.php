<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Makanan;
use App\Models\Kategori;
use App\Models\Supplier;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // ===========================
        // Hapus data lama
        // ===========================
        Makanan::query()->delete();
        Supplier::query()->delete();
        Kategori::query()->delete();

        // ===========================
        // Supplier (15 data)
        // ===========================
        $suppliers = [];
        for ($i = 1; $i <= 15; $i++) {
            $supplier = Supplier::create([
                'nama' => $faker->company,
                'alamat' => $faker->address,
                'telepon' => $faker->phoneNumber,
            ]);
            $suppliers[] = $supplier->id;
        }

        // ===========================
        // Kategori (15 data)
        // ===========================
        $kategoriNames = [
            'Makanan Ringan', 'Minuman', 'Nasi Box', 'Kue Tradisional', 'Seafood',
            'Ayam Goreng', 'Sate', 'Bakso', 'Mie', 'Snack', 
            'Dessert', 'Sayuran', 'Buah', 'Roti', 'Sambal'
        ];

        $kategoris = [];
        foreach ($kategoriNames as $name) {
            $kategori = Kategori::create(['nama' => $name]);
            $kategoris[$name] = $kategori->id; // Simpan id berdasarkan nama kategori
        }

        // ===========================
        // Makanan (15 data) dengan kategori realistis
        // ===========================
        $makananKategori = [
            'Nasi Goreng'      => 'Nasi Box',
            'Mie Goreng'       => 'Mie',
            'Bakso'            => 'Bakso',
            'Sate Ayam'        => 'Sate',
            'Ayam Goreng'      => 'Ayam Goreng',
            'Rendang'          => 'Ayam Goreng',
            'Soto Ayam'        => 'Ayam Goreng',
            'Gado-Gado'        => 'Sayuran',
            'Es Teh'           => 'Minuman',
            'Es Campur'        => 'Minuman',
            'Martabak'         => 'Kue Tradisional',
            'Klepon'           => 'Kue Tradisional',
            'Pisang Goreng'    => 'Kue Tradisional',
            'Siomay'           => 'Seafood',
            'Pempek'           => 'Seafood',
        ];

        foreach ($makananKategori as $namaMakanan => $kategoriNama) {
            Makanan::create([
                'nama' => $namaMakanan,
                'harga' => $faker->numberBetween(10000, 50000),
                'kategori_id' => $kategoris[$kategoriNama],
                'supplier_id' => $faker->randomElement($suppliers),
            ]);
        }

        $this->command->info('Seeder berhasil dijalankan: 15 Supplier, 15 Kategori, 15 Makanan (dummy Indonesia realistis)!');
    }
}
