<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class TestDataGenerator extends Seeder
{
    private array $categories = [
        'electronics' => ['Smartphone', 'Tablet', 'Laptop', 'Smartwatch', 'Headphones', 'Speaker', 'Camera', 'Drone'],
        'home' => ['Air Purifier', 'Humidifier', 'Vacuum', 'Blender', 'Mixer', 'Toaster', 'Coffee Maker'],
        'fashion' => ['T-Shirt', 'Jeans', 'Jacket', 'Shoes', 'Dress', 'Hat', 'Backpack'],
        'sports' => ['Yoga Mat', 'Dumbbells', 'Resistance Bands', 'Jump Rope', 'Exercise Ball'],
        'books' => ['Programming', 'Cookbook', 'Fiction', 'Business', 'Science', 'History'],
        'toys' => ['LEGO', 'Board Game', 'Puzzle', 'Action Figure', 'Remote Car'],
    ];

    private array $descriptors = [
        'Premium', 'Professional', 'Wireless', 'Smart', 'Portable', 'Ergonomic',
        'High-Speed', 'Eco-Friendly', 'Advanced', 'Ultra', 'Mini', 'Max', 'Pro'
    ];

    private array $materials = [
        'Aluminum', 'Stainless Steel', 'Plastic', 'Wood', 'Glass', 'Ceramic',
        'Leather', 'Silicon', 'Carbon Fiber', 'Brushed Metal'
    ];

    public function run(): void
    {
        $this->generateSmallCSV();
        $this->generateMediumCSV();
        $this->generateLargeCSV(1000);
        $this->generateLargeCSV(10000);
        
        $this->command->info('Test CSV files generated successfully!');
    }

    private function generateSmallCSV(): void
    {
        $filename = 'test_products_small.csv';
        $this->generateCSV($filename, 10);
        $this->command->info("Small CSV generated: storage/app/{$filename}");
    }

    private function generateMediumCSV(): void
    {
        $filename = 'test_products_medium.csv';
        $this->generateCSV($filename, 50);
        $this->command->info("Medium CSV generated: storage/app/{$filename}");
    }

    private function generateLargeCSV(int $count): void
    {
        $filename = "test_products_large_{$count}.csv";
        $this->generateCSV($filename, $count);
        $this->command->info("Large CSV ({$count} rows) generated: storage/app/{$filename}");
    }

    private function generateCSV(string $filename, int $rowCount): void
    {
        $file = fopen(storage_path("app/{$filename}"), 'w');
        
        // Header
        fputcsv($file, ['sku', 'name', 'description', 'price', 'stock_quantity', 'image_filename']);
        
        $usedSkus = [];
        
        for ($i = 1; $i <= $rowCount; $i++) {
            $product = $this->generateProduct($i, $usedSkus);
            fputcsv($file, $product);
            
            if ($i % 1000 === 0) {
                $this->command->info("Generated {$i} rows...");
            }
        }
        
        fclose($file);
    }

    private function generateProduct(int $index, array &$usedSkus): array
    {
        $category = array_rand($this->categories);
        $productType = $this->categories[$category][array_rand($this->categories[$category])];
        $descriptor = $this->descriptors[array_rand($this->descriptors)];
        $material = $this->materials[array_rand($this->materials)];
        
        // Generate unique SKU
        do {
            $sku = strtoupper(substr($category, 0, 3)) . str_pad($index, 6, '0', STR_PAD_LEFT);
        } while (in_array($sku, $usedSkus));
        
        $usedSkus[] = $sku;
        
        $name = "{$descriptor} {$productType}";
        $description = "{$material} {$productType} with advanced features and premium quality. Perfect for daily use.";
        
        $price = $this->generatePrice($category);
        $stock = rand(0, 200);
        $image = strtolower(str_replace(' ', '_', $productType)) . '_' . rand(1, 5) . '.jpg';
        
        return [
            'sku' => $sku,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock_quantity' => $stock,
            'image_filename' => $image
        ];
    }

    private function generatePrice(string $category): float
    {
        return match($category) {
            'electronics' => round(rand(5000, 20000) / 100, 2),
            'home' => round(rand(2000, 15000) / 100, 2),
            'fashion' => round(rand(1000, 10000) / 100, 2),
            'sports' => round(rand(500, 5000) / 100, 2),
            'books' => round(rand(500, 3000) / 100, 2),
            'toys' => round(rand(1000, 8000) / 100, 2),
            default => round(rand(1000, 10000) / 100, 2)
        };
    }
}