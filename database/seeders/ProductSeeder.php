<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categoryIds = Category::whereIn('name', [
            'Gaming Laptops',
            'Business Laptops',
            'Ultrabooks',
            'Student Laptops',
        ])->pluck('id', 'name');

        $gamingId = $categoryIds->get('Gaming Laptops');
        $businessId = $categoryIds->get('Business Laptops');
        $ultrabookId = $categoryIds->get('Ultrabooks');
        $studentId = $categoryIds->get('Student Laptops');

        // Gaming Laptops
        DB::table('products')->insert([
            'category_id' => $gamingId,
            'brand' => 'ASUS ROG',
            'model' => 'Strix G16',
            'name' => 'ASUS ROG Strix G16 Gaming Laptop',
            'description' => 'High-end gaming laptop with RTX 4090 graphics and 13th Gen Intel Core i9 processor.',
            'price' => 11999.00,
            'stock' => 5,
            'image_path' => '/images/asus-rog-strix-g16.jpg',
            'cpu' => 'Intel Core i9-13980HX',
            'gpu' => 'NVIDIA RTX 4090',
            'ram_gb' => 32,
            'storage' => '1TB NVMe SSD',
            'screen_size' => '16"',
            'os' => 'Windows 11 Pro',
            'extra_specs' => json_encode(['refresh_rate' => '240Hz', 'weight' => '2.6kg']),
        ]);

        DB::table('products')->insert([
            'category_id' => $gamingId,
            'brand' => 'MSI',
            'model' => 'Raider GE78',
            'name' => 'MSI Raider GE78 Gaming Laptop',
            'description' => 'Powerful gaming machine with RTX 4080 and fast SSD storage.',
            'price' => 9799.00,
            'stock' => 8,
            'image_path' => '/images/msi-raider-ge78.jpg',
            'cpu' => 'Intel Core i7-13700HX',
            'gpu' => 'NVIDIA RTX 4080',
            'ram_gb' => 16,
            'storage' => '512GB NVMe SSD',
            'screen_size' => '17.3"',
            'os' => 'Windows 11 Home',
            'extra_specs' => json_encode(['refresh_rate' => '165Hz', 'weight' => '3.1kg']),
        ]);

        DB::table('products')->insert([
            'category_id' => $gamingId,
            'brand' => 'Lenovo Legion',
            'model' => 'Pro 7i',
            'name' => 'Lenovo Legion Pro 7i Gaming Laptop',
            'description' => 'Balanced gaming laptop with excellent cooling system.',
            'price' => 8999.99,
            'stock' => 12,
            'image_path' => '/images/lenovo-legion-pro-7i.jpg',
            'cpu' => 'Intel Core i7-13700HX',
            'gpu' => 'NVIDIA RTX 4070',
            'ram_gb' => 16,
            'storage' => '512GB NVMe SSD',
            'screen_size' => '16"',
            'os' => 'Windows 11 Home',
            'extra_specs' => json_encode(['refresh_rate' => '165Hz', 'weight' => '2.8kg']),
        ]);

        // Business Laptops
        DB::table('products')->insert([
            'category_id' => $businessId,
            'brand' => 'Dell XPS',
            'model' => '15',
            'name' => 'Dell XPS 15 Business Laptop',
            'description' => 'Premium ultrabook perfect for business professionals and content creators.',
            'price' => 7999.00,
            'stock' => 10,
            'image_path' => '/images/dell-xps-15.jpg',
            'cpu' => 'Intel Core i7-13700H',
            'gpu' => 'NVIDIA RTX 4070',
            'ram_gb' => 16,
            'storage' => '512GB NVMe SSD',
            'screen_size' => '15.6"',
            'os' => 'Windows 11 Pro',
            'extra_specs' => json_encode(['display' => '4K OLED', 'weight' => '2.0kg']),
        ]);

        DB::table('products')->insert([
            'category_id' => $businessId,
            'brand' => 'ThinkPad',
            'model' => 'X1 Extreme',
            'name' => 'Lenovo ThinkPad X1 Extreme Business Laptop',
            'description' => 'Durable business laptop trusted by professionals worldwide.',
            'price' => 8069.00,
            'stock' => 15,
            'image_path' => '/images/thinkpad-x1-extreme.jpg',
            'cpu' => 'Intel Core i7-13700H',
            'gpu' => 'NVIDIA RTX 4080',
            'ram_gb' => 16,
            'storage' => '512GB NVMe SSD',
            'screen_size' => '15.6"',
            'os' => 'Windows 11 Pro',
            'extra_specs' => json_encode(['keyboard' => 'ThinkPad', 'weight' => '1.82kg']),
        ]);

        // Ultrabooks
        DB::table('products')->insert([
            'category_id' => $ultrabookId,
            'brand' => 'MacBook Pro',
            'model' => '14"',
            'name' => 'MacBook Pro 14-inch M2 Max',
            'description' => 'Sleek ultrabook with incredible performance and battery life.',
            'price' => 7499.00,
            'stock' => 7,
            'image_path' => '/images/macbook-pro-14.jpg',
            'cpu' => 'Apple M2 Max',
            'gpu' => 'Apple GPU 19-core',
            'ram_gb' => 16,
            'storage' => '512GB SSD',
            'screen_size' => '14"',
            'os' => 'macOS Ventura',
            'extra_specs' => json_encode(['weight' => '1.6kg', 'battery_hours' => '16+']),
        ]);

        DB::table('products')->insert([
            'category_id' => $ultrabookId,
            'brand' => 'HP Envy',
            'model' => '14',
            'name' => 'HP Envy 14 Ultrabook',
            'description' => 'Lightweight and elegant ultrabook for on-the-go professionals.',
            'price' => 4799.00,
            'stock' => 18,
            'image_path' => '/images/hp-envy-14.jpg',
            'cpu' => 'Intel Core Ultra 7 165H',
            'gpu' => 'Intel Iris Xe Graphics',
            'ram_gb' => 16,
            'storage' => '512GB NVMe SSD',
            'screen_size' => '14"',
            'os' => 'Windows 11 Home',
            'extra_specs' => json_encode(['weight' => '1.36kg', 'battery_hours' => '13+']),
        ]);

        // Student Laptops
        DB::table('products')->insert([
            'category_id' => $studentId,
            'brand' => 'ASUS VivoBook',
            'model' => '15',
            'name' => 'ASUS VivoBook 15 Student Laptop',
            'description' => 'Affordable and reliable laptop perfect for students.',
            'price' => 3699.00,
            'stock' => 25,
            'image_path' => '/images/asus-vivobook-15.jpg',
            'cpu' => 'AMD Ryzen 5 7520U',
            'gpu' => 'AMD Radeon Graphics',
            'ram_gb' => 8,
            'storage' => '256GB SSD',
            'screen_size' => '15.6"',
            'os' => 'Windows 11 Home',
            'extra_specs' => json_encode(['weight' => '1.8kg', 'battery_hours' => '10']),
        ]);

        DB::table('products')->insert([
            'category_id' => $studentId,
            'brand' => 'Acer Aspire',
            'model' => '5',
            'name' => 'Acer Aspire 5 Budget Laptop',
            'description' => 'Budget-friendly option with solid performance for everyday tasks.',
            'price' => 2799.00,
            'stock' => 30,
            'image_path' => '/images/acer-aspire-5.jpg',
            'cpu' => 'Intel Core i5-1235U',
            'gpu' => 'Intel Iris Xe Graphics',
            'ram_gb' => 8,
            'storage' => '256GB SSD',
            'screen_size' => '15.6"',
            'os' => 'Windows 11 Home',
            'extra_specs' => json_encode(['weight' => '1.9kg', 'battery_hours' => '7-8']),
        ]);
    }
}
