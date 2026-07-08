<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccessorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $accessoryCategoryId = Category::where('name', 'Laptop Accessories')->value('id');

        // Laptop Bags & Cases
        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Lenovo Legion',
            'model' => 'GB400',
            'name' => 'Lenovo Legion Gaming Backpack GB400',
            'description' => 'Durable gaming backpack with multiple compartments and cooling vents.',
            'price' => 299.00,
            'stock' => 20,
            'image_path' => '/images/lenovo-legion-gb400-backpack.jpg',
            'extra_specs' => json_encode(['capacity' => '26L', 'material' => 'polyester', 'gaming_optimized' => true]),
        ]);

        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Targus',
            'model' => 'Standard Laptop Case',
            'name' => 'Targus 15.6" Laptop Case',
            'description' => 'Durable protective laptop case for 15.6 inch laptops.',
            'price' => 61.99,
            'stock' => 35,
            'image_path' => '/images/targus-laptop-case.jpg',
            'extra_specs' => json_encode(['size_inch' => '15.6"', 'material' => 'neoprene', 'padded' => true]),
        ]);

        // USB Hubs & Docking
        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Anker',
            'model' => 'USB-C Hub',
            'name' => 'Anker 7-in-1 USB-C Hub',
            'description' => 'Compact hub with multiple USB ports, HDMI, and card reader.',
            'price' => 106.99,
            'stock' => 50,
            'image_path' => '/images/anker-usb-c-hub.jpg',
            'extra_specs' => json_encode(['ports' => '7', 'hdmi' => '4K@30Hz', 'power_delivery' => '100W']),
        ]);

        // Wireless Mice
        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Logitech',
            'model' => 'MX Master 3S',
            'name' => 'Logitech MX Master 3S Wireless Mouse',
            'description' => 'Advanced wireless mouse for professionals with customizable controls.',
            'price' => 309.00,
            'stock' => 30,
            'image_path' => '/images/logitech-mx-master-3s.jpg',
            'extra_specs' => json_encode(['dpi' => '8000', 'battery_hours' => '70', 'multi_device' => true]),
        ]);

        // Keyboards
        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Keychron',
            'model' => 'K8 Pro',
            'name' => 'Keychron K8 Pro Wireless Mechanical Keyboard',
            'description' => 'Compact mechanical keyboard with wireless connectivity.',
            'price' => 499.00,
            'stock' => 25,
            'image_path' => '/images/keychron-k8-pro.jpg',
            'extra_specs' => json_encode(['switch_type' => 'mechanical', 'wireless' => true, 'rgb_backlight' => true]),
        ]);

        // Cooling Pads
        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Havit',
            'model' => 'Cooling Pad Pro',
            'name' => 'Havit 5-Fan Laptop Cooling Pad',
            'description' => 'Effective cooling pad with multiple fans for gaming laptops.',
            'price' => 59.99,
            'stock' => 40,
            'image_path' => '/images/havit-cooling-pad.jpg',
            'extra_specs' => json_encode(['fans' => '5', 'noise_level' => 'quiet', 'max_laptop_inch' => '17"']),
        ]);

        // USB Cables & Adapters
        DB::table('products')->insert([
            'category_id' => $accessoryCategoryId,
            'brand' => 'Belkin',
            'model' => 'USB-C Cable',
            'name' => 'Belkin USB-C to USB-C Cable 2m',
            'description' => 'High-quality USB-C cable for charging and data transfer.',
            'price' => 39.99,
            'stock' => 100,
            'image_path' => '/images/belkin-usb-c-cable.jpg',
            'extra_specs' => json_encode(['length' => '2m', 'power_delivery' => '100W', 'data_transfer' => true]),
        ]);
    }
}
