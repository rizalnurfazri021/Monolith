<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@atelierveron.test'],
            [
                'name' => 'Atelier Véron Admin',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@atelierveron.test'],
            [
                'name' => 'Camille Laurent',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        $categories = [
            [
                'name' => 'Outerwear',
                'slug' => 'outerwear',
                'description' => 'Architectural coats, trenches, calfskin blousons, and heavyweight cashmere layers.',
            ],
            [
                'name' => 'Ready-to-Wear',
                'slug' => 'ready-to-wear',
                'description' => 'Tailored merino knitwear, wide-leg technical trousers, and structured shirting.',
            ],
            [
                'name' => 'Leather & Shoes',
                'slug' => 'leather-and-shoes',
                'description' => 'Brushed calfskin footwear and structured leather goods from Milan and Paris.',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $catData) {
            $category = Category::updateOrCreate(['slug' => $catData['slug']], $catData);
            $categoryMap[$catData['slug']] = $category->id;
        }

        $products = [
            [
                'category_id' => $categoryMap['outerwear'],
                'brand' => 'Maison Margiela',
                'name' => 'Double-Breasted Gabardine Trench',
                'description' => 'Heavyweight virgin wool gabardine trench coat with architectural lapels, storm flap, and horn buttons.',
                'price' => 2480.00,
                'stock' => 6,
                'sizes' => '46,48,50,52',
                'image' => '/images/products/margiela-trench.svg',
            ],
            [
                'category_id' => $categoryMap['ready-to-wear'],
                'brand' => 'Lemaire',
                'name' => 'Ribbed Merino Wool Knit Polo',
                'description' => 'Fine-gauge Italian merino wool polo sweater in slate gray with elongated collar and relaxed drape.',
                'price' => 740.00,
                'stock' => 12,
                'sizes' => 'XS,S,M,L',
                'image' => '/images/products/lemaire-polo.jpg',
            ],
            [
                'category_id' => $categoryMap['ready-to-wear'],
                'brand' => 'Our Legacy',
                'name' => 'Wide-Leg Technical Wool Trousers',
                'description' => 'Obsidian black Japanese wool-blend trousers cut with deep front pleats and full-length wide silhouette.',
                'price' => 620.00,
                'stock' => 10,
                'sizes' => '44,46,48,50',
                'image' => '/images/products/our-legacy-trousers.jpg',
            ],
            [
                'category_id' => $categoryMap['outerwear'],
                'brand' => 'Rick Owens',
                'name' => 'Cropped Calfskin Leather Blouson',
                'description' => 'Supple full-grain calfskin leather blouson featuring a cropped architectural waist and silver-tone zip.',
                'price' => 3190.00,
                'stock' => 4,
                'sizes' => '46,48,50,52',
                'image' => '/images/products/rick-owens-blouson.svg',
            ],
            [
                'category_id' => $categoryMap['ready-to-wear'],
                'brand' => 'Jil Sander',
                'name' => 'Concealed-Placket Poplin Shirt',
                'description' => 'Crisp organic cotton poplin shirt in off-white with minimalist concealed placket and dropped shoulder.',
                'price' => 890.00,
                'stock' => 15,
                'sizes' => 'S,M,L,XL',
                'image' => '/images/products/jil-sander-shirt.jpg',
            ],
            [
                'category_id' => $categoryMap['outerwear'],
                'brand' => 'Auralee',
                'name' => 'Double-Faced Cashmere Hoodie',
                'description' => 'Ultra-soft Mongolian double-faced cashmere knit hoodie in ash gray with seamless construction.',
                'price' => 1150.00,
                'stock' => 7,
                'sizes' => '3,4,5',
                'image' => '/images/products/auralee-hoodie.jpg',
            ],
            [
                'category_id' => $categoryMap['leather-and-shoes'],
                'brand' => 'Prada',
                'name' => 'Square-Toe Brushed Calfskin Derby',
                'description' => 'Hand-burnished calfskin leather derby shoes with signature square toe and stacked Goodyear-welted sole.',
                'price' => 1320.00,
                'stock' => 8,
                'sizes' => '41,42,43,44',
                'image' => '/images/products/prada-derby.jpg',
            ],
            [
                'category_id' => $categoryMap['leather-and-shoes'],
                'brand' => 'The Row',
                'name' => 'Structured Box Leather Crossbody',
                'description' => 'Minimalist architectural crossbody crafted from smooth box calfskin with custom brushed silver clasp.',
                'price' => 2890.00,
                'stock' => 5,
                'sizes' => 'ONE SIZE',
                'image' => '/images/products/the-row-bag.jpg',
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['brand'].' '.$item['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                array_merge($item, ['slug' => $slug])
            );
        }
    }
}
