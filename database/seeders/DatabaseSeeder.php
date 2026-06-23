<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'Admin Jenny',
            'email' => 'admin@jenny.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $customer = User::create([
            'name' => 'Jane Doe',
            'email' => 'customer@jenny.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
        ]);

        // 2. Create Categories
        $categoriesData = [
            [
                'name' => 'Lipsticks',
                'slug' => 'lipsticks',
                'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?q=80&w=600&auto=format&fit=crop',
                'description' => 'Rich pigments, matte and satin finishes in classic and contemporary shades.'
            ],
            [
                'name' => 'Makeup Kits',
                'slug' => 'makeup-kits',
                'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop',
                'description' => 'All-in-one professional cosmetics palettes for makeup enthusiasts.'
            ],
            [
                'name' => 'Face Creams',
                'slug' => 'face-creams',
                'image' => 'https://images.unsplash.com/photo-1608248597481-496100c80836?q=80&w=600&auto=format&fit=crop',
                'description' => 'Nourishing skincare formulas for a flawless, hydrated, and glowing complexion.'
            ],
            [
                'name' => 'Perfumes',
                'slug' => 'perfumes',
                'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?q=80&w=600&auto=format&fit=crop',
                'description' => 'Sensual, sophisticated fragrances and luxury perfumes that last all day.'
            ],
            [
                'name' => 'Earrings',
                'slug' => 'earrings',
                'image' => 'https://images.unsplash.com/photo-1635767798638-3e25273a8236?q=80&w=600&auto=format&fit=crop',
                'description' => 'Stunning drop, hoop, and stud imitation earrings for standard and statement wear.'
            ],
            [
                'name' => 'Necklaces',
                'slug' => 'necklaces',
                'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?q=80&w=600&auto=format&fit=crop',
                'description' => 'Elegant gold-plated, silver, and crystal neckpieces for formal and casual styling.'
            ],
            [
                'name' => 'Bracelets',
                'slug' => 'bracelets',
                'image' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?q=80&w=600&auto=format&fit=crop',
                'description' => 'Chic bangles, delicate chain links, and luxury charm bracelets.'
            ],
            [
                'name' => 'Rings',
                'slug' => 'rings',
                'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?q=80&w=600&auto=format&fit=crop',
                'description' => 'Exquisite cubic zirconia, gold-plated, and gemstone statement rings.'
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = Category::create($catData);
        }

        // 3. Create Products
        $productsData = [
            // Lipsticks
            [
                'category_id' => $categories['lipsticks']->id,
                'name' => 'Velvet Matte Crimson Lipstick',
                'slug' => 'velvet-matte-crimson-lipstick',
                'description' => 'An ultra-comfortable, long-wearing matte lipstick that delivers intense color payoff in a single swipe. Enriched with Vitamin E and Jojoba oil to keep your lips moist and velvety soft.',
                'price' => 29.99,
                'sale_price' => 24.99,
                'stock' => 50,
                'images' => [
                    'https://images.unsplash.com/photo-1586495777744-4413f21062fa?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1625093742435-6fa192b6fb10?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['lipsticks']->id,
                'name' => 'Satin Rosewood Liquid Lip Gloss',
                'slug' => 'satin-rosewood-liquid-lip-gloss',
                'description' => 'Get high-shine, non-sticky lips with this luxurious rosewood-tinted liquid lip gloss. Infused with coconut oil for deep hydration and a plumped appearance.',
                'price' => 19.99,
                'sale_price' => null,
                'stock' => 120,
                'images' => [
                    'https://images.unsplash.com/photo-1508746829417-e6f548d8d6ed?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Makeup Kits
            [
                'category_id' => $categories['makeup-kits']->id,
                'name' => 'Ultimate Nude Eyeshadow Palette',
                'slug' => 'ultimate-nude-eyeshadow-palette',
                'description' => 'A professionally curated palette featuring 18 highly pigmented shades ranging from soft matte transition colors to dazzling metallic shimmers. Perfect for daytime elegance and smoky evening looks.',
                'price' => 49.99,
                'sale_price' => 39.99,
                'stock' => 30,
                'images' => [
                    'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['makeup-kits']->id,
                'name' => 'Glow & Sculpt Contour Kit',
                'slug' => 'glow-and-sculpt-contour-kit',
                'description' => 'Define your features with this professional contour and highlight palette. Includes 3 matte shading powders and 3 luminous highlighters suited for all skin tones.',
                'price' => 35.00,
                'sale_price' => null,
                'stock' => 45,
                'images' => [
                    'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Face Creams
            [
                'category_id' => $categories['face-creams']->id,
                'name' => 'Hyaluronic Glow Hydrating Cream',
                'slug' => 'hyaluronic-glow-hydrating-cream',
                'description' => 'A lightweight gel-cream that locks in moisture for up to 72 hours. Fortified with multi-molecular weight hyaluronic acid and botanical extracts to soothe and revive dry, tired skin.',
                'price' => 42.99,
                'sale_price' => 34.99,
                'stock' => 80,
                'images' => [
                    'https://images.unsplash.com/photo-1608248597481-496100c80836?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['face-creams']->id,
                'name' => 'Vitamin C Radiance Brightening Moisturizer',
                'slug' => 'vitamin-c-radiance-brightening-moisturizer',
                'description' => 'Combat hyperpigmentation and reveal a radiant complexion with our Vitamin C moisturizer. Helps boost collagen synthesis and protects skin from oxidative environmental stress.',
                'price' => 38.00,
                'sale_price' => null,
                'stock' => 60,
                'images' => [
                    'https://images.unsplash.com/photo-1617897903246-719242758050?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Perfumes
            [
                'category_id' => $categories['perfumes']->id,
                'name' => 'Golden Amber Eau De Parfum',
                'slug' => 'golden-amber-eau-de-parfum',
                'description' => 'A warm, intoxicating fragrance blending notes of sweet amber, Madagascan vanilla, jasmine sambac, and a touch of smoky cedarwood. A premium long-lasting scent designed for unforgettable evenings.',
                'price' => 85.00,
                'sale_price' => 69.99,
                'stock' => 25,
                'images' => [
                    'https://images.unsplash.com/photo-1541643600914-78b084683601?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1594035910387-fea47794261f?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['perfumes']->id,
                'name' => 'Blossom Petals Rose Mist',
                'slug' => 'blossom-petals-rose-mist',
                'description' => 'A light, refreshing floral body spray bursting with fresh Bulgarian rose petals, pink peony, and clean white musk. Excellent for an uplifting morning spritz.',
                'price' => 45.00,
                'sale_price' => null,
                'stock' => 70,
                'images' => [
                    'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Earrings
            [
                'category_id' => $categories['earrings']->id,
                'name' => '18K Gold Plated Crystal Drop Earrings',
                'slug' => '18k-gold-plated-crystal-drop-earrings',
                'description' => 'Timeless elegance. Crafted from premium brass, plated in genuine 18K yellow gold, and accented by brilliant teardrop-shaped cubic zirconia crystals that catch light beautifully with every movement.',
                'price' => 39.99,
                'sale_price' => 29.99,
                'stock' => 40,
                'images' => [
                    'https://images.unsplash.com/photo-1635767798638-3e25273a8236?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['earrings']->id,
                'name' => 'Baroque Pearl Hoop Earrings',
                'slug' => 'baroque-pearl-hoop-earrings',
                'description' => 'Modern luxury meets classic charm. Classic sterling silver hoops dangling genuine, uniquely shaped baroque freshwater pearls. Hand-selected for optimal luster.',
                'price' => 48.00,
                'sale_price' => null,
                'stock' => 35,
                'images' => [
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Necklaces
            [
                'category_id' => $categories['necklaces']->id,
                'name' => 'Vintage Emerald Pendant Necklace',
                'slug' => 'vintage-emerald-pendant-necklace',
                'description' => 'A breathtaking Victorian-style imitation necklace. Features a sparkling emerald-green oval crystal set inside a delicate halo of micropave diamonds on a gold-plated adjustable chain.',
                'price' => 59.99,
                'sale_price' => 49.99,
                'stock' => 20,
                'images' => [
                    'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1602751584552-8ba73aad10e1?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['necklaces']->id,
                'name' => 'Dainty Layered Gold Chain Choker',
                'slug' => 'dainty-layered-gold-chain-choker',
                'description' => 'Perfect for layering. A minimal double-row necklace including a sleek plain choker chain and a secondary chain decorated with tiny, polished gold beads.',
                'price' => 25.00,
                'sale_price' => null,
                'stock' => 90,
                'images' => [
                    'https://images.unsplash.com/photo-1611085583191-a3b1a30a5a2a?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Bracelets
            [
                'category_id' => $categories['bracelets']->id,
                'name' => 'Luxury Crystal Tennis Bracelet',
                'slug' => 'luxury-crystal-tennis-bracelet',
                'description' => 'Bring glamour to your wrist with this classic tennis bracelet. Packed with uniform, brilliant-cut square zirconia elements, mounted securely with a double-trigger safety clasp.',
                'price' => 65.00,
                'sale_price' => 45.00,
                'stock' => 15,
                'images' => [
                    'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['bracelets']->id,
                'name' => 'Minimalist Gold Cuff Bangle',
                'slug' => 'minimalist-gold-cuff-bangle',
                'description' => 'A sleek, open-cuff bracelet design with rounded ball terminals. Flexible enough to adjust for a customized fit. Polished to a high-mirror gold luster.',
                'price' => 32.00,
                'sale_price' => null,
                'stock' => 55,
                'images' => [
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            // Rings
            [
                'category_id' => $categories['rings']->id,
                'name' => 'Queen Halo Sapphire Engagement Ring',
                'slug' => 'queen-halo-sapphire-engagement-ring',
                'description' => 'Royalty-inspired beauty. A deep sapphire-blue crystal centerpiece oval surrounded by a micro-halo of clear simulated diamond pave. Crafted in premium white-gold alloy plating.',
                'price' => 45.00,
                'sale_price' => 35.00,
                'stock' => 22,
                'images' => [
                    'https://images.unsplash.com/photo-1605100804763-247f67b3557e?q=80&w=600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?q=80&w=600&auto=format&fit=crop'
                ],
            ],
            [
                'category_id' => $categories['rings']->id,
                'name' => 'Stacked Gold Chevron Band Ring',
                'slug' => 'stacked-gold-chevron-band-ring',
                'description' => 'An elegant, V-shaped stackable ring band that flatters the finger. Delicate, polished 18k yellow gold-plated structure that matches beautifully with other rings.',
                'price' => 22.00,
                'sale_price' => null,
                'stock' => 110,
                'images' => [
                    'https://images.unsplash.com/photo-1598560917505-59a3ad559071?q=80&w=600&auto=format&fit=crop'
                ],
            ],
        ];

        $insertedProducts = [];
        foreach ($productsData as $prodData) {
            $insertedProducts[] = Product::create($prodData);
        }

        // 4. Create Reviews
        $reviewsList = [
            'Absolutely stunning quality! Highly recommended.',
            'Surpassed my expectations, looks extremely premium.',
            'Beautiful packaging and fast delivery. Very pleased!',
            'Excellent pigment and long-lasting wear.',
            'Perfect fit and lovely shine. Will buy more!'
        ];

        foreach ($insertedProducts as $product) {
            // Give 2-3 reviews per product
            $numReviews = rand(2, 4);
            for ($i = 0; $i < $numReviews; $i++) {
                Review::create([
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                    'rating' => rand(4, 5),
                    'comment' => $reviewsList[array_rand($reviewsList)],
                ]);
            }
        }
    }
}
