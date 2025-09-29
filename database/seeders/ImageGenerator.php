<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageGenerator extends Seeder
{
    private array $productImages = [
        'headphones', 'keyboard', 'mouse', 'monitor', 'dock', 'stand', 'sleeve', 'lamp',
        'webcam', 'ssd', 'phone', 'tablet', 'watch', 'earbuds', 'speaker', 'camera',
        'drone', 'vr', 'hub', 'vacuum', 'purifier', 'humidifier', 'thermostat', 'espresso',
        'blender', 'processor', 'mixer', 'fryer', 'toaster', 'slowcooker', 'jacket', 'jeans',
        'shoes', 'coat', 'backpack', 'sunglasses', 'watchband', 'wallet', 'cap', 'scarf',
        'book', 'yogamat', 'dumbbell', 'bands', 'rope', 'ball', 'lego', 'boardgame',
        'rcar', 'puzzle', 'figure', 'cream', 'shampoo', 'perfume', 'makeup', 'skincare'
    ];

    public function run(): void
    {
        $this->command->info('Generating sample product images...');
        
        foreach ($this->productImages as $product) {
            for ($i = 1; $i <= 5; $i++) {
                $this->generatePlaceholderImage("{$product}_{$i}.jpg", $product);
            }
        }
        
        $this->command->info('Sample images generated in storage/app/sample_images/');
    }

    private function generatePlaceholderImage(string $filename, string $productName): void
    {
        $width = 800;
        $height = 600;
        
        // Create a colored canvas
        $image = Image::canvas($width, $height, $this->generateColor($productName));
        
        // Add product text
        $image->text($productName, $width / 2, $height / 2 - 20, function($font) {
            $font->file(public_path('fonts/arial.ttf')); // You might need to adjust this path
            $font->size(48);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
        
        $image->text("Sample Product Image", $width / 2, $height / 2 + 40, function($font) {
            $font->file(public_path('fonts/arial.ttf'));
            $font->size(24);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
        
        // Save image
        Storage::disk('public')->put("sample_images/{$filename}", $image->encode('jpg'));
    }

    private function generateColor(string $text): string
    {
        $hash = md5($text);
        return '#' . substr($hash, 0, 6);
    }
}