# Database Setup Handoff

## What Has Been Done

- Laravel database tables are prepared for the laptop store.
- Core migrations exist for `users`, `categories`, `products`, `orders`, and `order_items`.
- Product schema was extended with laptop specs such as `brand`, `model`, `cpu`, `gpu`, `ram_gb`, `storage`, `screen_size`, `os`, and `extra_specs`.
- Seeders are created for categories, products, and accessories.
- Seed data now uses category-name lookup instead of hardcoded category IDs, so seeding is more stable.
- A temporary frontend test route exists at `/test-products` to confirm the database data is visible in the browser.
- A Blade view exists to show product images, category names, and RM prices.

## Database Setup Steps

1. Open the Laravel project folder:
   - `AWAD_assignment`

2. Make sure the database name in `.env` matches your MySQL database.
   - Example:
     - `DB_DATABASE=laptop_store`
     - `DB_USERNAME=root`
     - `DB_PASSWORD=`

3. Create the database in phpMyAdmin or MySQL if it does not exist yet.

4. Run the migrations 
   - `php artisan migrate`

5. Run the seeder
   - `php artisan db:seed`

6. Start the Laravel server:
   - `php artisan serve`

7. Open the test page in the browser:
   - `http://127.0.0.1:8000/test-products`

## What the Test Page Shows

- Product image from `public/images`
- Product name
- Category name
- Price formatted as `RM xx.xx`
