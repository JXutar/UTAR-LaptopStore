<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            'name' => 'Gaming Laptops',
            'description' => 'High-performance laptops designed for gaming and intensive tasks.',
        ]);

        DB::table('categories')->insert([
            'name' => 'Business Laptops',
            'description' => 'Reliable laptops for productivity and professional work.',
        ]);

        DB::table('categories')->insert([
            'name' => 'Ultrabooks',
            'description' => 'Thin and lightweight laptops for portability.',
        ]);

        DB::table('categories')->insert([
            'name' => 'Student Laptops',
            'description' => 'Affordable laptops suitable for students and everyday use.',
        ]);

        DB::table('categories')->insert([
            'name' => 'Laptop Accessories',
            'description' => 'Essential accessories and peripherals for laptops.',
        ]);
    }
}
