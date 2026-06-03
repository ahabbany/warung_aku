<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        $products = [
            // Snack
            [
                'category' => 'Snack',
                'name' => 'Keripik Pisang',
                'description' => 'Keripik pisang renyah dan gurih, dibuat dari pisang pilihan dengan rasa original yang manis dan gurih.',
                'price' => 10000,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Snack',
                'name' => 'Keripik Singkong Pedas',
                'description' => 'Keripik singkong dengan bumbu pedas yang menggugah selera, cocok untuk teman santai.',
                'price' => 12000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1599490659211-e3b7e8c6c4b0?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Snack',
                'name' => 'Kacang Atom',
                'description' => 'Kacang atom gurih dan renyah, camilan favorit sepanjang masa.',
                'price' => 8000,
                'stock' => 60,
                'image' => 'https://images.unsplash.com/photo-1604068549290-dea0e4a305ca?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category' => 'Snack',
                'name' => 'Roti Coklat',
                'description' => 'Roti dengan isian coklat leleh yang lembut dan manis, cocok untuk sarapan atau camilan.',
                'price' => 10000,
                'stock' => 45,
                'image' => 'https://images.unsplash.com/photo-1549931319-a545753467bf?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],

            // Minuman
            [
                'category' => 'Minuman',
                'name' => 'Teh Botol',
                'description' => 'Teh botol kesegaran asli dari teh pilihan, siap diminum kapan saja.',
                'price' => 5000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c14d4e9?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Kopi Susu Kekinian',
                'description' => 'Kopi susu dengan rasa kekinian, creamy dan nikmat.',
                'price' => 15000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => true,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Air Mineral 600ml',
                'description' => 'Air mineral murni dari sumber pegunungan, segar dan menyehatkan.',
                'price' => 3000,
                'stock' => 200,
                'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Jus Buah Segar',
                'description' => 'Jus buah segar tanpa pengawet, tersedia dalam berbagai varian rasa.',
                'price' => 12000,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1622597467836-f3285f2131b8?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],

            // Sembako
            [
                'category' => 'Sembako',
                'name' => 'Beras Premium 5kg',
                'description' => 'Beras premium kualitas terbaik, pulen dan enak untuk konsumsi sehari-hari.',
                'price' => 75000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Sembako',
                'name' => 'Minyak Goreng 1L',
                'description' => 'Minyak goreng berkualitas, jernih dan tahan panas.',
                'price' => 18000,
                'stock' => 35,
                'image' => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Sembako',
                'name' => 'Gula Pasir 1kg',
                'description' => 'Gula pasir putih bersih, manis alami untuk kebutuhan dapur Anda.',
                'price' => 16000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1586282033675-6f07aea1d820?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category' => 'Sembako',
                'name' => 'Telur Ayam 1kg',
                'description' => 'Telur ayam segar dari peternakan lokal, kaya protein.',
                'price' => 28000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],

            // Makanan Ringan
            [
                'category' => 'Makanan Ringan',
                'name' => 'Mie Instant Goreng',
                'description' => 'Mie instant goreng dengan bumbu lezat, siap dalam 3 menit.',
                'price' => 3500,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?w=400',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Makanan Ringan',
                'name' => 'Biskuit Coklat',
                'description' => 'Biskuit dengan lapisan coklat, renyah dan manis.',
                'price' => 12000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Makanan Ringan',
                'name' => 'Wafer Cream Vanila',
                'description' => 'Wafer renyah dengan isian cream vanila yang lembut.',
                'price' => 10000,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1579364046732-c21c2177730d?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category' => 'Makanan Ringan',
                'name' => 'Coklat Batang',
                'description' => 'Coklat batang premium dengan rasa creamy dan manis.',
                'price' => 15000,
                'stock' => 35,
                'image' => 'https://images.unsplash.com/photo-1606312619070-d48b4c652a52?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],

            // Kebutuhan Rumah Tangga
            [
                'category' => 'Kebutuhan Rumah Tangga',
                'name' => 'Sabun Cuci Piring',
                'description' => 'Sabun cuci piring dengan aroma segar, mampu membersihkan lemak membandel.',
                'price' => 8000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1585699324551-f6c309eedeca?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Kebutuhan Rumah Tangga',
                'name' => 'Pembersih Lantai',
                'description' => 'Pembersih lantai dengan aroma segar, membuat rumah wangi dan bersih.',
                'price' => 15000,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category' => 'Kebutuhan Rumah Tangga',
                'name' => 'Tisu Gulung',
                'description' => 'Tisu gulung 4 lapis, lembut dan kuat.',
                'price' => 12000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1606425263728-400476c50090?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category' => 'Kebutuhan Rumah Tangga',
                'name' => 'Shampoo Sachet',
                'description' => 'Shampoo sachet kemasan praktis untuk perjalanan.',
                'price' => 2000,
                'stock' => 150,
                'image' => 'https://images.unsplash.com/photo-1631729371254-42c2892f0e6e?w=400',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => $categories[$product['category']]->id,
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'image' => $product['image'],
                'is_best_seller' => $product['is_best_seller'],
                'is_new_arrival' => $product['is_new_arrival'],
                'is_active' => true,
            ]);
        }
    }
}
