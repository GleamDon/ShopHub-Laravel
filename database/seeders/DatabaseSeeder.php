<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Coupon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@shophub.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Electronic devices and accessories',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $clothing = Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
            'description' => 'Fashion clothing and apparel',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $smartphones = Category::create([
            'name' => 'Smartphones',
            'slug' => 'smartphones',
            'description' => 'Mobile phones and accessories',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'description' => 'Laptops and computers',
            'parent_id' => $electronics->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Men\'s Clothing',
            'slug' => 'mens-clothing',
            'description' => 'Clothing for men',
            'parent_id' => $clothing->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Women\'s Clothing',
            'slug' => 'womens-clothing',
            'description' => 'Clothing for women',
            'parent_id' => $clothing->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Product::create([
            'name' => 'iPhone 15 Pro',
            'slug' => 'iphone-15-pro',
            'sku' => 'IPH15PRO',
            'category_id' => 3,
            'price' => 55999.00,
            'sale_price' => 49999.00,
            'stock_quantity' => 50,
            'stock_status' => 'in_stock',
            'short_description' => 'Latest Apple iPhone with A17 Pro chip',
            'description' => 'The iPhone 15 Pro features the A17 Pro chip, titanium design, and an advanced camera system.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S24 Ultra',
            'slug' => 'samsung-galaxy-s24-ultra',
            'sku' => 'SAMGS24U',
            'category_id' => 3,
            'price' => 67999.00,
            'stock_quantity' => 30,
            'stock_status' => 'in_stock',
            'short_description' => 'Premium Android smartphone with S Pen',
            'description' => 'The Samsung Galaxy S24 Ultra comes with built-in S Pen, 200MP camera, and AI features.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'MacBook Pro 14"',
            'slug' => 'macbook-pro-14',
            'sku' => 'MBP14',
            'category_id' => 4,
            'price' => 109999.00,
            'sale_price' => 99999.00,
            'stock_quantity' => 20,
            'stock_status' => 'in_stock',
            'short_description' => 'Apple MacBook Pro with M3 Pro chip',
            'description' => 'The MacBook Pro 14-inch with M3 Pro chip delivers exceptional performance for creative professionals.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Premium Cotton T-Shirt',
            'slug' => 'premium-cotton-tshirt',
            'sku' => 'PCT001',
            'category_id' => 5,
            'price' => 1499.00,
            'stock_quantity' => 100,
            'stock_status' => 'in_stock',
            'short_description' => 'Comfortable 100% cotton t-shirt',
            'description' => 'A premium quality cotton t-shirt perfect for everyday wear.',
            'is_featured' => false,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Designer Denim Jeans',
            'slug' => 'designer-denim-jeans',
            'sku' => 'DDJ001',
            'category_id' => 5,
            'price' => 3999.00,
            'stock_quantity' => 45,
            'stock_status' => 'in_stock',
            'short_description' => 'Stylish designer denim jeans',
            'description' => 'Premium denim jeans with modern fit and stylish design.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Elegant Summer Dress',
            'slug' => 'elegant-summer-dress',
            'sku' => 'ESD001',
            'category_id' => 6,
            'price' => 4999.00,
            'sale_price' => 3999.00,
            'stock_quantity' => 35,
            'stock_status' => 'in_stock',
            'short_description' => 'Beautiful summer dress for women',
            'description' => 'A stunning summer dress perfect for any occasion.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 2500,
            'max_uses' => 100,
            'is_active' => true,
            'expires_at' => now()->addMonths(3),
        ]);

        Coupon::create([
            'code' => 'SAVE500',
            'type' => 'fixed',
            'value' => 500,
            'min_order_amount' => 5000,
            'max_uses' => 50,
            'is_active' => true,
            'expires_at' => now()->addMonths(1),
        ]);

        Coupon::create([
            'code' => 'FREESHIP',
            'type' => 'fixed',
            'value' => 500,
            'min_order_amount' => 3500,
            'max_uses' => null,
            'is_active' => true,
            'expires_at' => now()->addMonths(6),
        ]);
    }
}
