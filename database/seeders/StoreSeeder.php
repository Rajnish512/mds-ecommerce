<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample general-store catalog in INR. Safe to run more than once: it only
 * adds categories and products whose slugs don't exist yet, and skips
 * entirely once the store has products of its own.
 */
class StoreSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::exists()) {
            $this->command?->info('Products already exist; sample catalog not added.');

            return;
        }

        $catalog = [
            ['Electronics', 'Phones, audio and everyday gadgets.', [
                ['Wireless Bluetooth Earbuds', 1499, 2999, 40, true, 'Up to 24 hours of playback with the charging case, touch controls and a low-latency mode for games and video.'],
                ['20000 mAh Power Bank', 1299, 1999, 35, false, 'Fast-charge two devices at once with USB-C and USB-A ports. Slim aluminium body.'],
                ['Smart Fitness Band', 1999, 3499, 25, true, 'Tracks steps, heart rate and sleep, with 14-day battery life and water resistance.'],
                ['Portable Bluetooth Speaker', 1799, 2499, 18, false, 'Rich, room-filling sound in a splash-proof body with 12 hours of playtime.'],
                ['USB-C Fast Charger 33W', 699, 1199, 60, false, 'Compact wall charger with fast-charge support for phones, tablets and earbuds.'],
            ]],
            ['Fashion', 'Everyday wear for men and women.', [
                ['Cotton Crew-Neck T-Shirt', 399, 799, 120, true, '100% combed cotton, pre-shrunk and soft on the skin. Regular fit.'],
                ['Slim Fit Stretch Jeans', 1299, 2199, 45, false, 'Mid-rise denim with a touch of stretch for all-day comfort.'],
                ['Printed Cotton Kurta', 899, 1499, 50, true, 'Breathable cotton kurta with a straight cut, ideal for daily and festive wear.'],
                ['Canvas Sneakers', 1199, 1799, 30, false, 'Lightweight lace-up sneakers with a cushioned insole and durable rubber sole.'],
            ]],
            ['Home & Kitchen', 'Essentials for a comfortable home.', [
                ['Non-Stick Fry Pan 24 cm', 849, 1399, 40, true, 'Three-layer non-stick coating, induction compatible, with a cool-touch handle.'],
                ['Stainless Steel Water Bottle 1L', 499, 899, 80, false, 'Double-wall insulated: keeps drinks cold for 24 hours and hot for 12.'],
                ['Cotton Double Bedsheet Set', 1099, 1999, 25, false, 'Includes one double bedsheet and two pillow covers in 100% cotton.'],
                ['Airtight Storage Containers (Set of 6)', 649, 999, 35, false, 'BPA-free stackable containers with locking lids for grains, snacks and spices.'],
                ['LED Desk Lamp', 999, 1599, 20, false, 'Three brightness levels, flexible neck and a USB charging port.'],
            ]],
            ['Beauty & Personal Care', 'Skincare, haircare and grooming.', [
                ['Aloe Vera Face Wash 150 ml', 249, 349, 90, false, 'Gentle daily cleanser with aloe vera for fresh, hydrated skin.'],
                ['Herbal Hair Oil 200 ml', 299, 399, 70, true, 'Nourishing blend of coconut, amla and bhringraj oils.'],
                ['Cordless Beard Trimmer', 1199, 1999, 22, false, '20 length settings, 90 minutes of runtime and a washable head.'],
                ['SPF 50 Sunscreen Gel 50 g', 399, 549, 4, false, 'Lightweight, non-greasy broad-spectrum protection for daily use.'],
            ]],
            ['Grocery & Gourmet', 'Pantry staples and treats.', [
                ['Premium Assam Tea 500 g', 349, 450, 60, false, 'Strong, malty CTC tea leaves for a perfect cup of chai.'],
                ['California Almonds 500 g', 549, 749, 40, true, 'Crunchy, naturally sweet almonds packed fresh.'],
                ['Cold-Pressed Groundnut Oil 1L', 329, 399, 0, false, 'Traditionally cold-pressed for natural flavour and aroma.'],
            ]],
            ['Sports & Fitness', 'Gear for an active lifestyle.', [
                ['Anti-Slip Yoga Mat 6 mm', 699, 1199, 30, true, 'Cushioned, anti-slip mat with a carry strap. 183 × 61 cm.'],
                ['Adjustable Dumbbell Set 10 kg', 1899, 2999, 12, false, 'Pair of adjustable dumbbells with interchangeable plates and secure collars.'],
                ['Cricket Tennis Ball (Pack of 6)', 299, 399, 3, false, 'Durable, bright tennis balls for street and practice cricket.'],
            ]],
        ];

        foreach ($catalog as $i => [$name, $description, $products]) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'status' => 1, 'sort_order' => $i + 1],
            );

            foreach ($products as [$pName, $price, $mrp, $stock, $featured, $details]) {
                Product::firstOrCreate(['slug' => Str::slug($pName)], [
                    'category_id' => $category->id,
                    'name' => $pName,
                    'sku' => 'MDS-' . strtoupper(Str::substr(Str::slug($pName, ''), 0, 8)),
                    'short_description' => Str::before($details, '.') . '.',
                    'description' => $details,
                    'price' => $price,
                    'compare_price' => $mrp,
                    'stock' => $stock,
                    'is_featured' => $featured,
                    'status' => true,
                ]);
            }
        }

        $this->command?->info('Sample catalog added: ' . Product::count() . ' products.');
    }
}
