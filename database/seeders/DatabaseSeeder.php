<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\CategoryOffer;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks for truncation
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        \App\Models\ProductVariant::truncate();
        \App\Models\ProductImage::truncate();
        \App\Models\Product::truncate();
        \App\Models\Category::truncate();
        
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Admin User
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@imgoat.com'],
            [
                'name' => 'Admin IM Goat',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Categories
        // Categories
        $topCategories = [
            ['name' => 'Menswear', 'slug' => 'menswear'],
            ['name' => 'Womenswear', 'slug' => 'womenswear'],
            ['name' => 'Accessories', 'slug' => 'accessories']
        ];
        
        $subCategories = [
            'Menswear' => ['T-Shirts', 'Track Pants', 'Shorts', 'Jackets'],
            'Womenswear' => ['Tops', 'Leggings', 'Sports Bras'],
            'Accessories' => ['Caps', 'Socks', 'Bags']
        ];

        $categoryIds = [];
        foreach ($topCategories as $cat) {
            $created = Category::create($cat);
            if (isset($subCategories[$cat['name']])) {
                foreach ($subCategories[$cat['name']] as $subName) {
                    $sub = Category::create([
                        'name' => $subName,
                        'slug' => Str::slug($subName),
                        'parent_id' => $created->id
                    ]);
                    // Let products randomly be attached to subcategories
                    $categoryIds[] = $sub->id;
                }
            } else {
                $categoryIds[] = $created->id;
            }
        }

        // Dummy Products
        for ($i = 1; $i <= 20; $i++) {
            $name = 'Sportswear Item ' . $i;
            $product = Product::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => 'High-quality premium sportswear designed for athletes. Features breathable fabric and ergonomic design for maximum performance.',
                'price' => rand(499, 2499),
                'stock' => 100,
                'category_id' => $categoryIds[rand(0, count($categoryIds) - 1)],
                'is_featured' => $i <= 8,
            ]);

            // Add Product Images
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&q=80',
                'is_primary' => true,
            ]);

            // Add Variants
            foreach (['S', 'M', 'L', 'XL'] as $size) {
                foreach (['Black', 'White', 'Blue'] as $color) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'color' => $color,
                        'stock' => 10,
                    ]);
                }
            }
        }

        // Seed some System Settings
        \App\Models\SystemSetting::set('site_name', 'IM-GOAT');
        \App\Models\SystemSetting::set('contact_email', 'support@im-goat.com');
        \App\Models\SystemSetting::set('contact_phone', '+91 98765 43210');
        \App\Models\SystemSetting::set('office_address', 'No 58, 5th Main Road, K R Pura Extension, Bengaluru, Karnataka 560036');

        // Seed Hero Sliders (NEW JSON FORMAT)
        $sliders = [
            ['order' => 1, 'image' => 'https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&q=80&w=2000'],
            ['order' => 2, 'image' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&q=80&w=2000'],
            ['order' => 3, 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&q=80&w=2000'],
        ];
        \App\Models\SystemSetting::set('home_sliders', json_encode($sliders));

        // Seed Promo Banners (NEW JSON FORMAT)
        $banners = [
            ['order' => 1, 'link' => '/collections', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&q=80&w=1200'],
            ['order' => 2, 'link' => '/collections', 'image' => 'https://images.unsplash.com/photo-1608240366432-83b6399672ce?auto=format&fit=crop&q=80&w=1200'],
            ['order' => 3, 'link' => '/collections', 'image' => 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&q=80&w=1200'],
        ];
        \App\Models\SystemSetting::set('promo_banners', json_encode($banners));

        // Seed Homepage Category Selectors (NEW JSON FORMAT)
        $homeCats = [
            ['label' => 'Elite Training', 'link' => '/collections/menswear', 'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600&q=80'],
            ['label' => 'Pro Accessories', 'link' => '/collections/accessories', 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&q=80'],
            ['label' => 'Womens Performance', 'link' => '/collections/womenswear', 'image' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?w=600&q=80'],
            ['label' => 'Team Wear', 'link' => '/teamwear', 'image' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?w=600&q=80'],
        ];
        \App\Models\SystemSetting::set('homepage_categories', json_encode($homeCats));

        // Seed Coupons
        \App\Models\Coupon::truncate();
        \App\Models\Coupon::create([
            'code' => 'GOAT10',
            'type' => 'percent',
            'value' => 10,
            'min_order_amount' => 1000,
            'is_active' => true,
        ]);
        \App\Models\Coupon::create([
            'code' => 'WELCOME500',
            'type' => 'fixed',
            'value' => 500,
            'min_order_amount' => 5000,
            'is_active' => true,
        ]);

        // Seed Category Offers
        \App\Models\Offer::truncate();
        \App\Models\Offer::create([
            'title' => 'Training Pack Bundle',
            'category_id' => $categoryIds[0],
            'is_active' => true,
        ]);
    }
}
