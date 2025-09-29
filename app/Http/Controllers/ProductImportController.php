<?php

namespace App\Http\Controllers;

use App\Services\ProductImportService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductImportController extends Controller
{
    public function __construct(
        private ProductImportService $importService
    ) {}

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:102400', // 100MB max
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->storeAs('temp', uniqid() . '.csv');

        try {
            $results = $this->importService->importFromCsv(
                Storage::path($filePath),
                function ($processed, $total) {
                    // Progress callback for large files
                    if ($processed % 500 === 0) {
                        \Log::info("Processed {$processed} of {$total} rows");
                    }
                }
            );

            // Clean up temp file
            Storage::delete($filePath);

            return response()->json([
                'success' => true,
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            // Clean up temp file on error
            Storage::delete($filePath);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function template()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['sku', 'name', 'description', 'price', 'stock_quantity', 'image_filename']);
            fputcsv($file, ['SKU001', 'Sample Product', 'Product description', '29.99', '100', 'product_image.jpg']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
