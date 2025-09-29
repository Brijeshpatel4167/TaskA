<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductCsvGenerator extends Seeder
{
    public function run(): void
    {
        $filename = 'large_products_import.csv';
        $file = fopen(storage_path("app/{$filename}"), 'w');
        
        // Header
        fputcsv($file, ['sku', 'name', 'description', 'price', 'stock_quantity', 'image_filename']);
        
        // Generate 10,000 rows
        for ($i = 1; $i <= 10000; $i++) {
            fputcsv($file, [
                'SKU' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'Product ' . $i,
                'Description for product ' . $i,
                rand(100, 10000) / 100, // Random price between 1.00 and 100.00
                rand(0, 1000),
                'product_' . $i . '.jpg'
            ]);
            
            // Progress indicator for large files
            if ($i % 1000 === 0) {
                $this->command->info("Generated {$i} rows...");
            }
        }
        
        fclose($file);
        $this->command->info("CSV file generated: storage/app/{$filename}");
    }
}