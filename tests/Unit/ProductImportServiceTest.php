<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ProductImportService;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

class ProductImportServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductImportService $importService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->importService = app(ProductImportService::class);
    }

    public function test_upsert_creates_new_product()
    {
        $data = [
            'sku' => 'TEST001',
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 29.99,
            'stock_quantity' => 100,
        ];

        $result = $this->importService->upsertProduct($data);

        $this->assertEquals('created', $result['action']);
        $this->assertDatabaseHas('products', [
            'sku' => 'TEST001',
            'name' => 'Test Product',
            'price' => 29.99,
        ]);
    }

    public function test_upsert_updates_existing_product()
    {
        $product = Product::create([
            'sku' => 'TEST001',
            'name' => 'Original Name',
            'price' => 19.99,
        ]);

        $data = [
            'sku' => 'TEST001',
            'name' => 'Updated Name',
            'price' => 29.99,
        ];

        $result = $this->importService->upsertProduct($data);

        $this->assertEquals('updated', $result['action']);
        $this->assertDatabaseHas('products', [
            'sku' => 'TEST001',
            'name' => 'Updated Name',
            'price' => 29.99,
        ]);
    }

    public function test_upsert_restores_soft_deleted_product()
    {
        $product = Product::create([
            'sku' => 'TEST001',
            'name' => 'Test Product',
            'price' => 19.99,
        ]);
        
        $product->delete();

        $data = [
            'sku' => 'TEST001',
            'name' => 'Restored Product',
            'price' => 29.99,
        ];

        $result = $this->importService->upsertProduct($data);

        $this->assertEquals('updated', $result['action']);
        $this->assertDatabaseHas('products', [
            'sku' => 'TEST001',
            'deleted_at' => null,
        ]);
    }

    public function test_import_validates_required_columns()
    {
        Storage::fake('local');
        
        $csvContent = "name,price\nTest Product,29.99";
        $filePath = Storage::put('test.csv', $csvContent);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Missing required columns');

        $this->importService->importFromCsv(Storage::path('test.csv'));
    }

    public function test_import_handles_invalid_data()
    {
        Storage::fake('local');
        
        $csvContent = "sku,name,price\nINVALID_SKU,Test Product,invalid_price";
        $filePath = Storage::put('test.csv', $csvContent);

        $results = $this->importService->importFromCsv(Storage::path('test.csv'));

        $this->assertEquals(1, $results['invalid']);
        $this->assertNotEmpty($results['errors']);
    }

    public function test_import_handles_duplicate_skus_in_file()
    {
        Storage::fake('local');
        
        $csvContent = "sku,name,price\nTEST001,Product 1,29.99\nTEST001,Product 2,39.99";
        $filePath = Storage::put('test.csv', $csvContent);

        $results = $this->importService->importFromCsv(Storage::path('test.csv'));

        $this->assertEquals(1, $results['duplicates']);
        $this->assertEquals(1, $results['imported']); // Only first one should be imported
    }

    public function test_set_primary_image_is_idempotent()
    {
        $product = Product::create([
            'sku' => 'TEST001',
            'name' => 'Test Product',
            'price' => 29.99,
        ]);

        $image = \App\Models\Image::create([
            'upload_id' => 1,
            'filename' => 'test.jpg',
            'original_name' => 'test.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 1024,
            'checksum' => 'abc123',
            'path' => 'images/test.jpg',
        ]);

        // First time should attach and set as primary
        $result1 = $this->importService->setPrimaryImage($product, $image);
        $this->assertTrue($result1);
        $this->assertEquals($image->id, $product->fresh()->primary_image_id);

        // Second time should be no-op
        $result2 = $this->importService->setPrimaryImage($product, $image);
        $this->assertFalse($result2);
        $this->assertEquals($image->id, $product->fresh()->primary_image_id);
    }
}