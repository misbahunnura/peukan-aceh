<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['Kopi & Minuman', '☕'],
            ['Kuliner Pidie', '🍲'],
            ['Camilan Tradisional', '🍘'],
            ['Hasil Bumi Pidie', '🌶️'],
            ['Bumbu Dapur', '🫙'],
        ])->mapWithKeys(fn ($c) => [
            $c[0] => Category::create(['name' => $c[0], 'slug' => Str::slug($c[0]), 'icon' => $c[1]]),
        ]);

        $stalls = collect([
            ['Kupi Tangse Pidie', 'Pak Rahmat', 'Tangse', 'Kopi bubuk pilihan dari lapak UMKM Tangse, Pidie.', '6281200000001'],
            ['Dapur Mak Cut Sigli', 'Cut Nurhayati', 'Sigli', 'Olahan kuliner rumahan dan bumbu khas Pidie.', '6281200000002'],
            ['Lapak Mulieng Mutiara', 'Teuku Iqbal', 'Mutiara', 'Emping dan camilan tradisional olahan melinjo Pidie.', '6281200000003'],
            ['Hasil Bumi Geumpang', 'Pak Din', 'Geumpang', 'Hasil kebun dan pangan lokal pilihan dari Pidie.', '6281200000004'],
        ])->mapWithKeys(fn ($s) => [
            $s[0] => Stall::create([
                'name' => $s[0], 'slug' => Str::slug($s[0]), 'owner' => $s[1],
                'village' => $s[2], 'region' => $s[2], 'description' => $s[3], 'whatsapp' => $s[4],
            ]),
        ]);

        $products = [
            // stall, kategori, nama, deskripsi, harga, satuan, stok, unggulan
            ['Kupi Tangse Pidie', 'Kopi & Minuman', 'Kopi Bubuk Racikan Tangse 250 gr', 'Kopi bubuk sangrai untuk seduhan harian, diracik oleh UMKM di Tangse, Pidie.', 85000, 'bungkus', 40, true],
            ['Kupi Tangse Pidie', 'Kopi & Minuman', 'Kopi Bubuk Pidie 200 gr', 'Kopi bubuk siap seduh, cocok dinikmati bersama keluarga.', 65000, 'bungkus', 55, false],
            ['Dapur Mak Cut Sigli', 'Bumbu Dapur', 'Asam Sunti Pidie 100 gr', 'Belimbing wuluh yang diasinkan dan dikeringkan, praktis sebagai bumbu masakan Pidie.', 18000, 'bungkus', 120, true],
            ['Dapur Mak Cut Sigli', 'Kuliner Pidie', 'Keumamah Ikan Kayu Pidie', 'Olahan ikan kayu berbumbu yang praktis sebagai lauk dan teman nasi.', 45000, 'toples', 30, false],
            ['Dapur Mak Cut Sigli', 'Kuliner Pidie', 'Timphan Pidie Isi 10', 'Kue tradisional berisi kelapa, dibungkus daun pisang dan dibuat segar.', 35000, 'kotak', 25, true],
            ['Lapak Mulieng Mutiara', 'Camilan Tradisional', 'Emping Mulieng Pidie 250 gr', 'Emping renyah dari buah melinjo, camilan yang lekat dengan Pidie.', 40000, 'bungkus', 60, true],
            ['Lapak Mulieng Mutiara', 'Camilan Tradisional', 'Kerupuk Mulieng Sigli 250 gr', 'Kerupuk melinjo gurih, cocok untuk teman makan atau camilan.', 35000, 'bungkus', 40, false],
            ['Lapak Mulieng Mutiara', 'Camilan Tradisional', 'Kue Bhoi Pidie Isi 10', 'Kue tradisional berbahan telur dan tepung dengan tekstur ringan.', 25000, 'kotak', 35, false],
            ['Hasil Bumi Geumpang', 'Hasil Bumi Pidie', 'Melinjo Kering Pidie 250 gr', 'Melinjo kering pilihan untuk bahan emping dan olahan rumahan.', 40000, 'bungkus', 60, false],
            ['Hasil Bumi Geumpang', 'Hasil Bumi Pidie', 'Minyak Nilam Pidie 10 ml', 'Minyak nilam dalam kemasan kecil, cocok untuk kebutuhan aromatik.', 55000, 'botol', 35, true],
            ['Hasil Bumi Geumpang', 'Hasil Bumi Pidie', 'Beras Pidie Pulen 5 kg', 'Beras pilihan dari hasil pertanian lokal Pidie.', 78000, 'karung', 50, false],
        ];

        foreach ($products as [$stall, $cat, $name, $desc, $price, $unit, $stock, $featured]) {
            Product::create([
                'stall_id' => $stalls[$stall]->id,
                'category_id' => $categories[$cat]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $desc,
                'price' => $price,
                'unit' => $unit,
                'stock' => $stock,
                'is_featured' => $featured,
            ]);
        }

        $this->call(PidieProduceSeeder::class);
        $this->call(AdminSeeder::class);
    }
}
