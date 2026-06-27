<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Minuman Kopi',
                'description' => 'Berbagai jenis minuman kopi seperti espresso, latte, cappuccino, dll.',
            ],
            [
                'name' => 'Minuman Non-Kopi',
                'description' => 'Minuman selain kopi seperti teh, jus, coklat, dll.',
            ],
            [
                'name' => 'Makanan Ringan',
                'description' => 'Camilan dan snack seperti gorengan, roti, kue, dll.',
            ],
            [
                'name' => 'Bahan Baku',
                'description' => 'Bahan mentah untuk produksi seperti biji kopi, susu, gula, dll.',
            ],
            [
                'name' => 'Peralatan',
                'description' => 'Peralatan pendukung seperti gelas, sedotan, tissue, dll.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
