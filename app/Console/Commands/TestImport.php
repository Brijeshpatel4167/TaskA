<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ProductImportService;
use Illuminate\Support\Facades\Storage;

class TestImport extends Command
{
    protected $signature = 'test:import {file=test_products_small.csv}';
    protected $description = 'Test product import with sample data';

    public function handle(ProductImportService $importService)
    {
        $filename = $this->argument('file');
        $filePath = storage_path("app/{$filename}");

        if (!file_exists($filePath)) {
            $this->error("File not found: {$filename}");
            $this->info("Available test files:");
            $files = Storage::files('');
            foreach ($files as $file) {
                if (str_contains($file, 'test_products')) {
                    $this->info("- {$file}");
                }
            }
            return 1;
        }

        $this->info("Testing import with: {$filename}");
        $this->info("File size: " . number_format(filesize($filePath)) . " bytes");

        $startTime = microtime(true);
        
        try {
            $results = $importService->importFromCsv($filePath, function($processed, $total) {
                if ($processed % 100 === 0) {
                    $this->info("Processed {$processed}/{$total} rows...");
                }
            });
            
            $endTime = microtime(true);
            $executionTime = round($endTime - $startTime, 2);

            $this->info("\n🎉 Import completed in {$executionTime} seconds");
            $this->info("📊 Results:");
            $this->info("   Total: {$results['total']}");
            $this->info("   ✅ Imported: {$results['imported']}");
            $this->info("   🔄 Updated: {$results['updated']}");
            $this->info("   ❌ Invalid: {$results['invalid']}");
            $this->info("   ⚠️ Duplicates: {$results['duplicates']}");

            if (!empty($results['errors'])) {
                $this->error("\nErrors encountered:");
                foreach (array_slice($results['errors'], 0, 10) as $error) {
                    $this->error("  - {$error}");
                }
                if (count($results['errors']) > 10) {
                    $this->error("  ... and " . (count($results['errors']) - 10) . " more errors");
                }
            }

        } catch (\Exception $e) {
            $this->error("Import failed: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}