<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateTestData extends Command
{
    protected $signature = 'test:generate 
                            {size=small : Size of test data (small, medium, large, xlarge)}
                            {--rows=1000 : Number of rows for large datasets}';
    
    protected $description = 'Generate test CSV data for product imports';

    public function handle()
    {
        $size = $this->argument('size');
        $rows = $this->option('rows');

        $sizes = [
            'small' => 10,
            'medium' => 50,
            'large' => 1000,
            'xlarge' => 10000
        ];

        if (!array_key_exists($size, $sizes)) {
            $this->error("Invalid size. Available: small, medium, large, xlarge");
            return 1;
        }

        $rowCount = $size === 'xlarge' ? $rows : $sizes[$size];
        $filename = "test_products_{$size}.csv";

        $this->info("Generating {$rowCount} products in {$filename}...");

        $file = fopen(storage_path("app/{$filename}"), 'w');
        fputcsv($file, ['sku', 'name', 'description', 'price', 'stock_quantity', 'image_filename']);

        $categories = ['ELEC', 'HOME', 'FASH', 'SPRT', 'BOOK', 'TOYS'];
        $products = [
            'Laptop', 'Phone', 'Tablet', 'Watch', 'Headphones', 'Speaker', 'Camera',
            'Jacket', 'Shoes', 'Backpack', 'Book', 'Game', 'Tool', 'Device'
        ];

        $bar = $this->output->createProgressBar($rowCount);

        for ($i = 1; $i <= $rowCount; $i++) {
            $category = $categories[array_rand($categories)];
            $product = $products[array_rand($products)];
            $sku = "{$category}" . str_pad($i, 6, '0', STR_PAD_LEFT);
            
            $data = [
                'sku' => $sku,
                'name' => "Test {$product} {$i}",
                'description' => "Description for test product {$i}",
                'price' => round(rand(1000, 50000) / 100, 2),
                'stock_quantity' => rand(0, 200),
                'image_filename' => strtolower($product) . '_' . rand(1, 5) . '.jpg'
            ];

            fputcsv($file, $data);
            $bar->advance();
        }

        fclose($file);
        $bar->finish();

        $this->info("\n✅ Test data generated: storage/app/{$filename}");
        $this->info("📁 File size: " . number_format(filesize(storage_path("app/{$filename}"))) . " bytes");

        return 0;
    }
}