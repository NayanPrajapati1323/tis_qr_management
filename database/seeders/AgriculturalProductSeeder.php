<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AgriculturalProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Premium Wheat Quality A1', 'url' => 'https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?w=800&q=80', 'price' => 20.0],
            ['name' => 'Organic Corn Fresh Feed', 'url' => 'https://images.unsplash.com/photo-1601493700631-2b1619b6c636?w=800&q=80', 'price' => 15.0],
            ['name' => 'Basmati Rice Imperial', 'url' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=800&q=80', 'price' => 30.0],
            ['name' => 'Fresh Soybean Organic', 'url' => 'https://images.unsplash.com/photo-1631481878411-cf7a58bce955?w=800&q=80', 'price' => 25.0],
            ['name' => 'Raw Cotton Fibers', 'url' => 'https://images.unsplash.com/photo-1582260656002-3f1bb9a98e94?w=800&q=80', 'price' => 40.0],
            ['name' => 'Red Apples Orchard', 'url' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6bcc6?w=800&q=80', 'price' => 10.0],
            ['name' => 'Navel Oranges Farm', 'url' => 'https://images.unsplash.com/photo-1582979512210-99b6a53386f9?w=800&q=80', 'price' => 12.0],
            ['name' => 'Cherry Tomatoes Vine', 'url' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=800&q=80', 'price' => 8.0],
            ['name' => 'Farm Potatoes Golden', 'url' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=800&q=80', 'price' => 6.0],
            ['name' => 'Fresh Carrots Orange', 'url' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=800&q=80', 'price' => 5.0],
        ];

        foreach ($products as $p) {
            Product::create([
                'name' => $p['name'],
                'name_ar' => null,
                'code' => strtoupper(Str::random(6)),
                'slug' => Str::slug($p['name']) . '-' . rand(1000, 9999),
                'shop_id' => 1, // Assign to the first shop/admin
                'product_thumbnail' => $p['url'], // Store URL straight away
                'brand_id' => null,
                'price' => $p['price'],
                'buy_price' => $p['price'] * 0.8,
                'quantity' => rand(50, 200),
                'min_order_quantity' => 1,
                'discount_price' => null,
                'short_description' => 'High quality ' . strtolower($p['name']) . ' harvested from the best farms.',
                'short_description_ar' => null,
                'description' => '<p>High quality ' . strtolower($p['name']) . ' harvested from the best farms. It is rich in nutrients and carefully packaged.</p>',
                'description_ar' => null,
                'is_active' => 1,
                'is_approve' => 1,
                'is_featured' => rand(0, 1),
                'is_new' => 1,
                'unit' => 'kg',
                'video_id' => null,
                'meta_title' => $p['name'],
                'meta_description' => 'High quality ' . strtolower($p['name']),
                'meta_keywords' => strtolower(str_replace(' ', ',', $p['name'])),
                'unit_measurement_add' => 0,
                'category_id' => 1, // Default to 1
                'created_by' => 1,
            ]);
        }
    }
}
