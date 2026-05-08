<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Slide;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Admin',
            'email'     => 'admin@wineshop.vn',
            'password'  => Hash::make('password'),
            'role'      => 1,
            'is_active' => true,
        ]);

        // Customer
        User::create([
            'name'      => 'Nguyễn Văn A',
            'email'     => 'customer@wineshop.vn',
            'password'  => Hash::make('password'),
            'role'      => 0,
            'is_active' => true,
        ]);

        // Categories
        $cats = [
            ['name' => 'Rượu Vang Đỏ',   'description' => 'Rượu vang đỏ nhập khẩu cao cấp'],
            ['name' => 'Rượu Vang Trắng', 'description' => 'Rượu vang trắng thơm ngon'],
            ['name' => 'Rượu Vang Hồng',  'description' => 'Rượu vang hồng nhẹ nhàng'],
            ['name' => 'Rượu Champagne',  'description' => 'Champagne và sparkling wine'],
            ['name' => 'Rượu Whisky',     'description' => 'Whisky cao cấp các loại'],
        ];

        $categoryIds = [];
        foreach ($cats as $cat) {
            $c = Category::create([
                'name'        => $cat['name'],
                'slug'        => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active'   => true,
            ]);
            $categoryIds[] = $c->id;
        }

        // Products
        $products = [
            ['name' => 'Château Margaux 2018',    'price' => 3500000, 'sale_price' => 2990000, 'origin' => 'Pháp',    'alcohol' => '13.5', 'volume' => '750ml', 'is_new' => true,  'is_featured' => true,  'cat' => 0],
            ['name' => 'Opus One 2019',            'price' => 5200000, 'sale_price' => null,    'origin' => 'Mỹ',      'alcohol' => '14.5', 'volume' => '750ml', 'is_new' => true,  'is_featured' => true,  'cat' => 0],
            ['name' => 'Penfolds Grange 2017',     'price' => 4800000, 'sale_price' => 4200000, 'origin' => 'Úc',      'alcohol' => '14.0', 'volume' => '750ml', 'is_new' => false, 'is_featured' => true,  'cat' => 0],
            ['name' => 'Cloudy Bay Sauvignon',     'price' => 850000,  'sale_price' => 720000,  'origin' => 'NZ',      'alcohol' => '13.0', 'volume' => '750ml', 'is_new' => true,  'is_featured' => false, 'cat' => 1],
            ['name' => 'Kim Crawford White',       'price' => 680000,  'sale_price' => null,    'origin' => 'NZ',      'alcohol' => '12.5', 'volume' => '750ml', 'is_new' => false, 'is_featured' => false, 'cat' => 1],
            ['name' => 'Whispering Angel Rosé',    'price' => 1200000, 'sale_price' => 990000,  'origin' => 'Pháp',    'alcohol' => '13.0', 'volume' => '750ml', 'is_new' => true,  'is_featured' => true,  'cat' => 2],
            ['name' => 'Moët & Chandon Brut',      'price' => 1800000, 'sale_price' => null,    'origin' => 'Pháp',    'alcohol' => '12.0', 'volume' => '750ml', 'is_new' => false, 'is_featured' => true,  'cat' => 3],
            ['name' => 'Veuve Clicquot Yellow',    'price' => 2200000, 'sale_price' => 1950000, 'origin' => 'Pháp',    'alcohol' => '12.5', 'volume' => '750ml', 'is_new' => false, 'is_featured' => false, 'cat' => 3],
            ['name' => 'Johnnie Walker Blue',      'price' => 3200000, 'sale_price' => null,    'origin' => 'Scotland','alcohol' => '40.0', 'volume' => '750ml', 'is_new' => false, 'is_featured' => true,  'cat' => 4],
            ['name' => 'Macallan 12 Year',         'price' => 2800000, 'sale_price' => 2500000, 'origin' => 'Scotland','alcohol' => '40.0', 'volume' => '700ml', 'is_new' => true,  'is_featured' => false, 'cat' => 4],
        ];

        foreach ($products as $p) {
            Product::create([
                'category_id' => $categoryIds[$p['cat']],
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'price'       => $p['price'],
                'sale_price'  => $p['sale_price'],
                'stock'       => rand(10, 100),
                'origin'      => $p['origin'],
                'alcohol'     => $p['alcohol'],
                'volume'      => $p['volume'],
                'is_new'      => $p['is_new'],
                'is_featured' => $p['is_featured'],
                'is_active'   => true,
                'description' => 'Rượu vang cao cấp ' . $p['name'] . ' nhập khẩu chính hãng.',
            ]);
        }

        // Coupon
        Coupon::create([
            'code'       => 'WELCOME10',
            'type'       => 'percent',
            'value'      => 10,
            'min_order'  => 500000,
            'max_uses'   => 100,
            'used_count' => 0,
            'expires_at' => now()->addYear(),
            'is_active'  => true,
        ]);

        Coupon::create([
            'code'       => 'SAVE50K',
            'type'       => 'fixed',
            'value'      => 50000,
            'min_order'  => 300000,
            'max_uses'   => 50,
            'used_count' => 0,
            'expires_at' => now()->addMonths(6),
            'is_active'  => true,
        ]);
    }
}
