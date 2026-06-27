<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     */
    public function run(): void
    {
        // Ambil kategori berdasarkan nama
        $kopiCategory = Category::where('name', 'Minuman Kopi')->first();
        $nonKopiCategory = Category::where('name', 'Minuman Non-Kopi')->first();
        $snackCategory = Category::where('name', 'Makanan Ringan')->first();
        $bahanCategory = Category::where('name', 'Bahan Baku')->first();
        $alatCategory = Category::where('name', 'Peralatan')->first();

        $products = [
            // Minuman Kopi
            [
                'category_id' => $kopiCategory->id,
                'name' => 'Espresso',
                'sku' => 'WP-0001',
                'unit' => 'cup',
                'buy_price' => 8000,
                'sell_price' => 15000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Kopi espresso single shot',
            ],
            [
                'category_id' => $kopiCategory->id,
                'name' => 'Americano',
                'sku' => 'WP-0002',
                'unit' => 'cup',
                'buy_price' => 9000,
                'sell_price' => 18000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Espresso dengan air panas',
            ],
            [
                'category_id' => $kopiCategory->id,
                'name' => 'Cappuccino',
                'sku' => 'WP-0003',
                'unit' => 'cup',
                'buy_price' => 12000,
                'sell_price' => 22000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Kopi dengan susu foam',
            ],
            [
                'category_id' => $kopiCategory->id,
                'name' => 'Latte',
                'sku' => 'WP-0004',
                'unit' => 'cup',
                'buy_price' => 12000,
                'sell_price' => 23000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Kopi dengan steamed milk',
            ],
            [
                'category_id' => $kopiCategory->id,
                'name' => 'Kopi Susu',
                'sku' => 'WP-0005',
                'unit' => 'cup',
                'buy_price' => 10000,
                'sell_price' => 18000,
                'current_stock' => 0,
                'min_stock' => 10,
                'description' => 'Kopi dengan susu segar',
            ],

            // Minuman Non-Kopi
            [
                'category_id' => $nonKopiCategory->id,
                'name' => 'Teh Tarik',
                'sku' => 'WP-0006',
                'unit' => 'cup',
                'buy_price' => 7000,
                'sell_price' => 15000,
                'current_stock' => 0,
                'min_stock' => 10,
                'description' => 'Teh dengan susu',
            ],
            [
                'category_id' => $nonKopiCategory->id,
                'name' => 'Coklat Panas',
                'sku' => 'WP-0007',
                'unit' => 'cup',
                'buy_price' => 10000,
                'sell_price' => 20000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Minuman coklat hangat',
            ],
            [
                'category_id' => $nonKopiCategory->id,
                'name' => 'Jus Jeruk',
                'sku' => 'WP-0008',
                'unit' => 'cup',
                'buy_price' => 8000,
                'sell_price' => 18000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Jus jeruk segar',
            ],

            // Makanan Ringan
            [
                'category_id' => $snackCategory->id,
                'name' => 'Pisang Goreng',
                'sku' => 'WP-0009',
                'unit' => 'pcs',
                'buy_price' => 1500,
                'sell_price' => 3000,
                'current_stock' => 0,
                'min_stock' => 20,
                'description' => 'Pisang goreng crispy',
            ],
            [
                'category_id' => $snackCategory->id,
                'name' => 'Singkong Goreng',
                'sku' => 'WP-0010',
                'unit' => 'pcs',
                'buy_price' => 1000,
                'sell_price' => 2500,
                'current_stock' => 0,
                'min_stock' => 20,
                'description' => 'Singkong goreng renyah',
            ],
            [
                'category_id' => $snackCategory->id,
                'name' => 'Roti Bakar',
                'sku' => 'WP-0011',
                'unit' => 'pcs',
                'buy_price' => 5000,
                'sell_price' => 12000,
                'current_stock' => 0,
                'min_stock' => 10,
                'description' => 'Roti bakar dengan berbagai topping',
            ],

            // Bahan Baku
            [
                'category_id' => $bahanCategory->id,
                'name' => 'Biji Kopi Arabica',
                'sku' => 'WP-0012',
                'unit' => 'kg',
                'buy_price' => 85000,
                'sell_price' => 120000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Biji kopi arabica premium',
            ],
            [
                'category_id' => $bahanCategory->id,
                'name' => 'Susu UHT',
                'sku' => 'WP-0013',
                'unit' => 'liter',
                'buy_price' => 18000,
                'sell_price' => 25000,
                'current_stock' => 0,
                'min_stock' => 10,
                'description' => 'Susu UHT full cream',
            ],
            [
                'category_id' => $bahanCategory->id,
                'name' => 'Gula Pasir',
                'sku' => 'WP-0014',
                'unit' => 'kg',
                'buy_price' => 12000,
                'sell_price' => 15000,
                'current_stock' => 0,
                'min_stock' => 10,
                'description' => 'Gula pasir putih',
            ],

            // Peralatan
            [
                'category_id' => $alatCategory->id,
                'name' => 'Gelas Plastik',
                'sku' => 'WP-0015',
                'unit' => 'pack',
                'buy_price' => 15000,
                'sell_price' => 20000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Gelas plastik 1 pack isi 50',
            ],
            [
                'category_id' => $alatCategory->id,
                'name' => 'Sedotan',
                'sku' => 'WP-0016',
                'unit' => 'pack',
                'buy_price' => 8000,
                'sell_price' => 12000,
                'current_stock' => 0,
                'min_stock' => 5,
                'description' => 'Sedotan plastik 1 pack isi 100',
            ],
            [
                'category_id' => $alatCategory->id,
                'name' => 'Tissue',
                'sku' => 'WP-0017',
                'unit' => 'pack',
                'buy_price' => 10000,
                'sell_price' => 15000,
                'current_stock' => 0,
                'min_stock' => 10,
                'description' => 'Tissue makan',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
