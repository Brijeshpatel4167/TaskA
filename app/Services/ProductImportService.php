<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Image;
use League\Csv\Reader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProductImportService
{
    protected array $requiredColumns = [
        'sku',
        'name',
        'price'
    ];

    protected array $validationRules = [
        'sku' => 'required|string|max:100',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock_quantity' => 'nullable|integer|min:0',
        'image_filename' => 'nullable|string'
    ];

    public function importFromCsv(string $filePath, ?callable $progressCallback = null): array
    {
        $csv = Reader::createFromPath($filePath, 'r');
        $csv->setHeaderOffset(0);
        
        $header = $csv->getHeader();
        $this->validateHeader($header);
        
        $results = [
            'total' => 0,
            'imported' => 0,
            'updated' => 0,
            'invalid' => 0,
            'duplicates' => 0,
            'errors' => []
        ];

        $skusProcessed = [];
        
        foreach ($csv->getRecords() as $index => $record) {
            $results['total']++;
            
            try {
                $validatedData = $this->validateRow($record, $index + 2); // +2 for header and 1-based index
                
                // Check for duplicate SKU in this import
                if (in_array($validatedData['sku'], $skusProcessed)) {
                    $results['duplicates']++;
                    $results['errors'][] = "Row " . ($index + 2) . ": Duplicate SKU '{$validatedData['sku']}' in import file";
                    continue;
                }
                
                $skusProcessed[] = $validatedData['sku'];
                
                $result = $this->upsertProduct($validatedData);
                
                if ($result['action'] === 'created') {
                    $results['imported']++;
                } else {
                    $results['updated']++;
                }
                
            } catch (ValidationException $e) {
                $results['invalid']++;
                $results['errors'][] = "Row " . ($index + 2) . ": " . implode(', ', $e->errors());
            } catch (\Exception $e) {
                $results['invalid']++;
                $results['errors'][] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
            
            // Call progress callback if provided
            if ($progressCallback && $index % 100 === 0) {
                $progressCallback($index, $results['total']);
            }
        }
        
        return $results;
    }

    protected function validateHeader(array $header): void
    {
        $missingColumns = array_diff($this->requiredColumns, $header);
        
        if (!empty($missingColumns)) {
            throw new \Exception('Missing required columns: ' . implode(', ', $missingColumns));
        }
    }

    protected function validateRow(array $data, int $rowNumber): array
    {
        $validator = Validator::make($data, $this->validationRules);
        
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
        
        return $validator->validated();
    }

    public function upsertProduct(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $existingProduct = Product::withTrashed()->where('sku', $data['sku'])->first();
            
            if ($existingProduct) {
                if ($existingProduct->trashed()) {
                    $existingProduct->restore();
                }
                
                $existingProduct->update($data);
                
                // Handle image linking if provided
                if (!empty($data['image_filename'])) {
                    $this->linkImageToProduct($existingProduct, $data['image_filename']);
                }
                
                return ['action' => 'updated', 'product' => $existingProduct];
            }
            
            $product = Product::create($data);
            
            // Handle image linking if provided
            if (!empty($data['image_filename'])) {
                $this->linkImageToProduct($product, $data['image_filename']);
            }
            
            return ['action' => 'created', 'product' => $product];
        });
    }

    protected function linkImageToProduct(Product $product, string $imageFilename): void
    {
        // Find image by filename
        $image = Image::where('filename', $imageFilename)
                     ->orWhere('original_name', $imageFilename)
                     ->first();
        
        if ($image && !$product->images()->where('image_id', $image->id)->exists()) {
            $product->images()->attach($image->id);
            
            // Set as primary image if not set
            if (!$product->primary_image_id) {
                $product->update(['primary_image_id' => $image->id]);
            }
        }
    }

    public function setPrimaryImage(Product $product, Image $image): bool
    {
        // Check if image is already attached to product
        if (!$product->images()->where('image_id', $image->id)->exists()) {
            $product->images()->attach($image->id);
        }
        
        // Update primary image if different
        if ($product->primary_image_id !== $image->id) {
            $product->update(['primary_image_id' => $image->id]);
            return true;
        }
        
        return false;
    }
}