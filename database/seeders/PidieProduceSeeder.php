<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PidieProduceSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'hasil-bumi-pidie')->firstOrFail();
        $stall = Stall::where('slug', 'hasil-bumi-geumpang')->firstOrFail();

        $products = [
            [
                'Pinang Kering Pidie 250 gr',
                'Pinang kering pilihan dari hasil kebun lokal Pidie.',
                25000,
                'bungkus',
                40,
                false,
            ],
            [
                'Cengkeh Kering Pidie 100 gr',
                'Cengkeh kering beraroma untuk campuran bumbu dan minuman.',
                35000,
                'bungkus',
                35,
                false,
            ],
            [
                'Kakao Pidie 500 gr',
                'Biji kakao pilihan dari hasil kebun lokal Pidie, cocok untuk bahan olahan.',
                45000,
                'bungkus',
                25,
                true,
            ],
            [
                'Kelapa Lokal Pidie',
                'Kelapa pilihan dari petani Pidie, cocok untuk santan dan berbagai olahan.',
                12000,
                'butir',
                50,
                false,
            ],
            [
                'Cabai Merah Pidie 250 gr',
                'Cabai merah pilihan dari hasil kebun lokal Pidie.',
                18000,
                'bungkus',
                30,
                false,
            ],
        ];

        foreach ($products as [$name, $description, $price, $unit, $stock, $featured]) {
            Product::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'stall_id' => $stall->id,
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'unit' => $unit,
                    'stock' => $stock,
                    'is_featured' => $featured,
                ]
            );
        }
    }
}
