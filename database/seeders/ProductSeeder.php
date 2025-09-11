<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin and regular user
        $admin = User::where('email', 'admin@gmail.com')->first();
        $user = User::where('email', 'user@gmail.com')->first();
        //$admin = User::where('email', 'admin@example.com')->first();
        //$user = User::where('email', 'user@example.com')->first();
        
        // Sample product data
        $products = [
            // Admin products
            [
                'title' => 'Professional Camera',
                'description' => 'High-end DSLR camera with 24MP sensor, perfect for professional photography. Includes multiple shooting modes, 4K video recording, and advanced autofocus system.',
                'price' => 2499.99,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Wireless Headphones',
                'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life. Features advanced ANC technology, comfortable over-ear design, and superior sound quality.',
                'price' => 349.99,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Smart Watch Pro',
                'description' => 'Advanced fitness tracker and smartwatch with heart rate monitoring, GPS, and water resistance. Compatible with iOS and Android devices.',
                'price' => 299.99,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Gaming Laptop',
                'description' => 'High-performance gaming laptop with RTX 4060, 16GB RAM, and 1TB SSD. Features 144Hz display and RGB keyboard for ultimate gaming experience.',
                'price' => 1599.99,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Tablet Pro 12.9"',
                'description' => 'Professional tablet with M2 chip, 12.9" Liquid Retina display, and Apple Pencil support. Perfect for creative professionals and digital artists.',
                'price' => 1099.99,
                'user_id' => $admin->id,
            ],
            
            // Regular user products
            [
                'title' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker with 360-degree sound. Features 20-hour battery life and built-in microphone for hands-free calls.',
                'price' => 79.99,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical gaming keyboard with Cherry MX switches. Features customizable backlighting and programmable keys for gaming and productivity.',
                'price' => 149.99,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Webcam HD 1080p',
                'description' => 'Full HD webcam with auto-focus and noise-cancelling microphone. Perfect for video conferencing, streaming, and content creation.',
                'price' => 69.99,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Smartphone Stand',
                'description' => 'Adjustable aluminum smartphone stand with anti-slip base. Compatible with all smartphones and small tablets. Perfect for video calls and content viewing.',
                'price' => 19.99,
                'user_id' => $user->id,
            ],
            [
                'title' => 'USB-C Hub',
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, SD card reader, and 100W power delivery. Essential accessory for modern laptops and tablets.',
                'price' => 49.99,
                'user_id' => $user->id,
            ],
            
            // More products for pagination testing
            [
                'title' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with precision tracking and long battery life. Features customizable buttons and comfortable grip for all-day use.',
                'price' => 39.99,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'External SSD 1TB',
                'description' => 'Portable external SSD with 1TB storage and USB 3.2 Gen 2. Features fast transfer speeds up to 1050MB/s and durable aluminum design.',
                'price' => 129.99,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Monitor 27" 4K',
                'description' => '27-inch 4K UHD monitor with IPS panel and HDR support. Features USB-C connectivity and built-in speakers for complete workspace solution.',
                'price' => 449.99,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Desk Lamp LED',
                'description' => 'Smart LED desk lamp with adjustable color temperature and brightness. Features touch controls and USB charging port.',
                'price' => 34.99,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Power Bank 20000mAh',
                'description' => 'High-capacity power bank with fast charging support. Features dual USB-A and USB-C ports for charging multiple devices simultaneously.',
                'price' => 59.99,
                'user_id' => $admin->id,
            ],
        ];
        
        // Create products
        foreach ($products as $product) {
            Product::create($product);
        }
        
        $this->command->info('Products seeded successfully!');
    }
}
