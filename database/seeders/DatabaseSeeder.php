<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();


        $users = [
            [
                'name' => 'Owner Sidoarjo Heritage',
                'email' => 'owner@sidoarjoheritage.com',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'address_street' => 'Jl. Pahlawan No. 1, Sidoarjo',
                'address_city' => 'Sidoarjo',
                'address_postal_code' => '61213',
                'phone' => '081234567890',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
                'address_street' => 'Jl. Raya Darmo No. 45',
                'address_city' => 'Surabaya',
                'address_postal_code' => '60241',
                'phone' => '089876543210',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Driver Sidoarjo',
                'email' => 'driver@sidoarjoheritage.com',
                'password' => Hash::make('password123'),
                'role' => 'driver',
                'address_street' => 'Jl. Pahlawan No. 2, Sidoarjo',
                'address_city' => 'Sidoarjo',
                'address_postal_code' => '61213',
                'phone' => '08122334455',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
                'address_street' => 'Perum Taman Pinang Indah',
                'address_city' => 'Sidoarjo',
                'address_postal_code' => '61214',
                'phone' => '085566778899',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        ];
        DB::table('users')->insert($users);

        // 2. Seed Categories
        $categories = [
            ['name' => 'Olahan Seafood', 'slug' => Str::slug('Olahan Seafood'), 'icon' => 'fa-fish', 'description' => 'Hasil olahan laut khas pesisir Sidoarjo', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Kue Tradisional', 'slug' => Str::slug('Kue Tradisional'), 'icon' => 'fa-bowl-food', 'description' => 'Kue basah dan jajanan pasar otentik', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Camilan Kering', 'slug' => Str::slug('Camilan Kering'), 'icon' => 'fa-cookie-bite', 'description' => 'Kerupuk dan camilan renyah tahan lama', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bumbu & Sambal', 'slug' => Str::slug('Bumbu & Sambal'), 'icon' => 'fa-pepper-hot', 'description' => 'Bumbu masakan khas seperti Petis', 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('categories')->insert($categories);

        // 3. Seed Products
        $products = [
            [
                'category_id' => 1, // Seafood
                'name' => 'Bandeng Asap Sidoarjo',
                'slug' => Str::slug('Bandeng Asap Sidoarjo'),
                'description' => 'Ikan bandeng segar pilihan yang diasap secara tradisional. Rasanya gurih dan tahan lama.',
                'price' => 75000,
                'stock' => 50,
                'image' => 'https://via.placeholder.com/600x400.png/ffeedd?text=Bandeng+Asap',
                'weight_gram' => 500,
                'is_active' => true,
                'is_best_seller' => true,
                'rating_avg' => 0,
                'rating_count' => 0,
                'serving_size' => 4,
                'taste_profile' => 'gurih',
                'sugar_level' => 'rendah',
                'salt_level' => 'tinggi',
                'contains_seafood' => true,
                'contains_fish' => true,
                'shelf_life_days' => 7,
                'profit_margin' => 25.00,
                'production_difficulty' => 'sulit',
                'is_stock_surplus' => false,
                'is_material_expensive' => false,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => 3, // Camilan Kering
                'name' => 'Krupuk Udang Nyoto',
                'slug' => Str::slug('Krupuk Udang Nyoto'),
                'description' => 'Krupuk udang asli dengan komposisi udang yang melimpah. Renyah dan lezat.',
                'price' => 35000,
                'stock' => 100,
                'image' => 'https://via.placeholder.com/600x400.png/ffeedd?text=Krupuk+Udang',
                'weight_gram' => 250,
                'is_active' => true,
                'is_best_seller' => true,
                'rating_avg' => 0,
                'rating_count' => 0,
                'serving_size' => 5,
                'taste_profile' => 'gurih',
                'sugar_level' => 'rendah',
                'salt_level' => 'tinggi',
                'contains_seafood' => true,
                'contains_fish' => false,
                'shelf_life_days' => 180,
                'profit_margin' => 15.00,
                'production_difficulty' => 'mudah',
                'is_stock_surplus' => true,
                'is_material_expensive' => false,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => 4, // Bumbu
                'name' => 'Petis Udang Sidoarjo Premium',
                'slug' => Str::slug('Petis Udang Sidoarjo Premium'),
                'description' => 'Petis kental dengan rasa udang yang kuat. Cocok untuk rujak cingur atau tahu campur.',
                'price' => 25000,
                'stock' => 200,
                'image' => 'https://via.placeholder.com/600x400.png/ffeedd?text=Petis+Udang',
                'weight_gram' => 300,
                'is_active' => true,
                'is_best_seller' => true,
                'rating_avg' => 0,
                'rating_count' => 0,
                'serving_size' => 10,
                'taste_profile' => 'manis',
                'sugar_level' => 'tinggi',
                'salt_level' => 'sedang',
                'contains_seafood' => true,
                'contains_fish' => false,
                'shelf_life_days' => 90,
                'profit_margin' => 10.00,
                'production_difficulty' => 'sedang',
                'is_stock_surplus' => false,
                'is_material_expensive' => false,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => 2, // Kue Tradisional
                'name' => 'Kue Lumpur Bakar',
                'slug' => Str::slug('Kue Lumpur Bakar'),
                'description' => 'Kue lumpur yang dimasak dengan cara dibakar arang, memberikan aroma khas dan tekstur lembut.',
                'price' => 40000,
                'stock' => 20,
                'image' => 'https://via.placeholder.com/600x400.png/ffeedd?text=Kue+Lumpur',
                'weight_gram' => 400,
                'is_active' => true,
                'is_best_seller' => false,
                'rating_avg' => 0,
                'rating_count' => 0,
                'serving_size' => 2,
                'taste_profile' => 'manis',
                'sugar_level' => 'tinggi',
                'salt_level' => 'rendah',
                'contains_seafood' => false,
                'contains_fish' => false,
                'shelf_life_days' => 2,
                'profit_margin' => 18.00,
                'production_difficulty' => 'sulit',
                'is_stock_surplus' => false,
                'is_material_expensive' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ];
        DB::table('products')->insert($products);

        // 4. Seed Orders
        $orders = [
            [
                'user_id' => 2, // Budi
                'order_code' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '089876543210',
                'customer_email' => 'budi@gmail.com',
                'delivery_method' => 'delivery',
                'delivery_address' => 'Jl. Raya Darmo No. 45',
                'delivery_city' => 'Surabaya',
                'delivery_postal_code' => '60241',
                'subtotal' => 110000,
                'shipping_cost' => 15000,
                'total_amount' => 125000,
                'status' => 'completed',
                'payment_method' => 'midtrans',
                'midtrans_order_id' => 'MID-' . Str::random(10),
                'paid_at' => Carbon::now()->subDays(4),
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'user_id' => 3, // Siti
                'order_code' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => 'Siti Aminah',
                'customer_phone' => '085566778899',
                'customer_email' => 'siti@gmail.com',
                'delivery_method' => 'pickup',
                'delivery_address' => null,
                'delivery_city' => null,
                'delivery_postal_code' => null,
                'subtotal' => 40000,
                'shipping_cost' => 0,
                'total_amount' => 40000,
                'status' => 'paid',
                'payment_method' => 'midtrans',
                'midtrans_order_id' => 'MID-' . Str::random(10),
                'paid_at' => Carbon::now(),
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now(),
            ]
        ];
        DB::table('orders')->insert($orders);

        // 5. Seed Order Items
        $orderItems = [
            // Budi Order (Bandeng Asap & Krupuk Udang)
            ['order_id' => 1, 'product_id' => 1, 'product_name' => 'Bandeng Asap Sidoarjo', 'product_price' => 75000, 'quantity' => 1, 'subtotal' => 75000, 'created_at' => $now, 'updated_at' => $now],
            ['order_id' => 1, 'product_id' => 2, 'product_name' => 'Krupuk Udang Nyoto', 'product_price' => 35000, 'quantity' => 1, 'subtotal' => 35000, 'created_at' => $now, 'updated_at' => $now],
            // Siti Order (Kue Lumpur)
            ['order_id' => 2, 'product_id' => 4, 'product_name' => 'Kue Lumpur Bakar', 'product_price' => 40000, 'quantity' => 1, 'subtotal' => 40000, 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('order_items')->insert($orderItems);

        // 6. Seed Testimonials
        $testimonials = [
            [
                'customer_name' => 'Budi Santoso',
                'product_id' => 1,
                'order_id' => 1,
                'rating' => 5,
                'review' => 'Bandengnya sangat gurih dan bumbunya meresap sampai ke dalam. Asapnya terasa pas, cocok banget untuk oleh-oleh keluarga di rumah!',
                'is_approved' => true,
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'customer_name' => 'Budi Santoso',
                'product_id' => 2,
                'order_id' => 1,
                'rating' => 4,
                'review' => 'Krupuk udangnya renyah dan terasa udangnya, cuma pas datang agak sedikit hancur kemasannya, tapi rasanya tetap enak.',
                'is_approved' => true,
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ]
        ];
        DB::table('testimonials')->insert($testimonials);

        // 7. Seed Store Settings
        DB::table('store_settings')->insert([
            'store_name' => 'Sidoarjo Heritage',
            'store_tagline' => 'Pusat Oleh-oleh Otentik Khas Delta Sidoarjo',
            'store_description' => 'Mendukung Transformasi Digital UMKM Sidoarjo. Kami menghadirkan berbagai varian oleh-oleh khas Sidoarjo dengan kualitas terbaik langsung dari para pengrajin lokal.',
            'store_address' => 'Jl. Pahlawan No. 1, Sidoarjo, Jawa Timur',
            'store_phone' => '081234567890',
            'store_email' => 'info@sidoarjoheritage.com',
            'instagram_url' => 'https://instagram.com/sidoarjoheritage',
            'created_at' => $now,
            'updated_at' => $now
        ]);
    }
}
