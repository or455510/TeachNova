<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Products;
use App\Models\reviews;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'TechNova Admin',
            'email' => 'admin@technova.test',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'TechNova Customer',
            'email' => 'customer@technova.test',
        ]);

        $categoryNames = [
            'Smartphones',
            'Laptops',
            'Tablets',
            'Smart Watches',
            'Headphones',
            'Gaming',
            'Accessories',
            'Computer Hardware',
        ];

        $categories = collect($categoryNames)->mapWithKeys(function (string $name) {
            return [$name => Category::create([
                'name' => $name,
                'is_active' => true,
            ])];
        });

        $products = [
            [
                'category' => 'Smartphones',
                'name' => 'iPhone 15 Pro Max',
                'price' => 1199.00,
                'stock' => 18,
                'main_image' => 'assets/img/products/iphone-15-pro-max.jpg',
                'description' => "Flagship smartphone with a titanium design, brilliant Super Retina XDR display, A17 Pro performance, pro camera system, and all-day battery life.\n\nFeatures: 6.7-inch OLED display, 256GB storage, 48MP main camera, USB-C, 5G connectivity.",
            ],
            [
                'category' => 'Smartphones',
                'name' => 'Samsung Galaxy S24 Ultra',
                'price' => 1299.00,
                'stock' => 22,
                'main_image' => 'assets/img/products/galaxy-s24-ultra.jpg',
                'description' => "Premium Android phone built for power users with a sharp AMOLED display, advanced camera zoom, AI productivity tools, and S Pen support.\n\nFeatures: 6.8-inch QHD+ display, 512GB storage, 200MP camera, 5G, long-life battery.",
            ],
            [
                'category' => 'Laptops',
                'name' => 'MacBook Pro 14-inch',
                'price' => 1999.00,
                'stock' => 12,
                'main_image' => 'assets/img/products/macbook-pro-14.jpg',
                'description' => "A compact professional laptop for creators and developers with a stunning Liquid Retina XDR display and exceptional performance.\n\nFeatures: 14-inch display, Apple silicon performance, 16GB memory, 512GB SSD, long battery life.",
            ],
            [
                'category' => 'Laptops',
                'name' => 'Dell XPS 13',
                'price' => 1099.00,
                'stock' => 16,
                'main_image' => 'assets/img/products/dell-xps-13.jpg',
                'description' => "Sleek ultraportable laptop with premium build quality, fast performance, and a bright edge-to-edge display for work anywhere.\n\nFeatures: 13.4-inch display, Intel Core processor, 16GB RAM, 512GB SSD, Wi-Fi 6E.",
            ],
            [
                'category' => 'Tablets',
                'name' => 'iPad Pro 12.9',
                'price' => 1099.00,
                'stock' => 14,
                'main_image' => 'assets/img/products/ipad-pro-129.jpg',
                'description' => "Large-screen tablet designed for creative workflows, note-taking, editing, and entertainment with desktop-class responsiveness.\n\nFeatures: 12.9-inch display, 256GB storage, Apple Pencil support, USB-C, pro-grade speakers.",
            ],
            [
                'category' => 'Smart Watches',
                'name' => 'Apple Watch Series 9',
                'price' => 399.00,
                'stock' => 30,
                'main_image' => 'assets/img/products/apple-watch-series-9.jpg',
                'description' => "Smart watch for fitness, health tracking, notifications, and everyday convenience with a bright always-on display.\n\nFeatures: GPS, heart-rate tracking, sleep tracking, water resistance, fast charging.",
            ],
            [
                'category' => 'Headphones',
                'name' => 'Sony WH-1000XM5 Headphones',
                'price' => 349.00,
                'stock' => 24,
                'main_image' => 'assets/img/products/sony-wh-1000xm5.jpg',
                'description' => "Premium wireless noise-cancelling headphones with excellent comfort, rich sound, and clear voice calls.\n\nFeatures: active noise cancellation, Bluetooth multipoint, 30-hour battery, quick charge, soft-fit earcups.",
            ],
            [
                'category' => 'Gaming',
                'name' => 'PlayStation 5',
                'price' => 499.00,
                'stock' => 10,
                'main_image' => 'assets/img/products/playstation-5.jpg',
                'description' => "Next-generation gaming console with ultra-fast loading, immersive haptics, ray-traced visuals, and a growing library of exclusive games.\n\nFeatures: 4K gaming, SSD storage, DualSense controller support, HDR, 3D audio.",
            ],
            [
                'category' => 'Accessories',
                'name' => 'Logitech MX Master 3S',
                'price' => 99.00,
                'stock' => 40,
                'main_image' => 'assets/img/products/logitech-mx-master-3s.jpg',
                'description' => "Ergonomic wireless mouse for productivity with quiet clicks, precise tracking, and seamless multi-device control.\n\nFeatures: 8K DPI sensor, USB-C charging, quiet buttons, horizontal scroll, Bluetooth and receiver support.",
            ],
            [
                'category' => 'Computer Hardware',
                'name' => 'RTX 4070 Graphics Card',
                'price' => 599.00,
                'stock' => 8,
                'main_image' => 'assets/img/products/rtx-4070.jpg',
                'description' => "High-performance graphics card for smooth 1440p gaming, creator workloads, streaming, and AI-accelerated applications.\n\nFeatures: ray tracing support, DLSS-class upscaling, 12GB graphics memory, efficient cooling, PCIe interface.",
            ],
            [
                'category' => 'Accessories',
                'name' => 'Anker USB-C 8-in-1 Hub',
                'price' => 79.00,
                'stock' => 35,
                'main_image' => 'assets/img/products/usb-c-hub.jpg',
                'description' => "Slim USB-C hub that expands laptops and tablets with essential ports for monitors, storage, cards, and charging.\n\nFeatures: HDMI, USB-A, USB-C power delivery, SD card reader, compact aluminum body.",
            ],
        ];

        $createdProducts = collect($products)->map(function (array $product) use ($categories) {
            return Products::create([
                'category_id' => $categories[$product['category']]->id,
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'main_image' => $product['main_image'],
                'is_active' => true,
            ]);
        });

        $reviewSamples = [
            ['Maya Chen', 'maya@example.com', 'The laptop arrived fast, sealed, and exactly as described. TechNova feels like a proper electronics store.'],
            ['Omar Hassan', 'omar@example.com', 'Great price on the headphones and the product details made it easy to compare features before buying.'],
            ['Nadia Smith', 'nadia@example.com', 'Checkout was simple and the smartphone packaging was excellent. I will shop here again for accessories.'],
            ['Daniel Brooks', 'daniel@example.com', 'The gaming console was in stock when everywhere else was sold out. Smooth experience from cart to delivery.'],
        ];

        foreach ($reviewSamples as $index => [$name, $email, $content]) {
            reviews::create([
                'name' => $name,
                'email' => $email,
                'product_id' => $createdProducts[$index]->id,
                'content' => $content,
            ]);
        }
    }
}
