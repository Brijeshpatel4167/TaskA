<?php

use App\Http\Controllers\ProductImportController;
use App\Http\Controllers\ImageUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Product Import Routes
Route::prefix('products')->group(function () {
    Route::get('/import', function () {
        return view('products.import');
    })->name('products.import');
    
    Route::post('/import', [ProductImportController::class, 'import'])->name('products.import.process');
    Route::get('/import/template', [ProductImportController::class, 'template'])->name('products.import.template');
});

// Image Upload Routes
Route::prefix('upload')->group(function () {
    Route::post('/init', [ImageUploadController::class, 'initUpload'])->name('upload.init');
    Route::post('/{upload}/chunk', [ImageUploadController::class, 'uploadChunk'])->name('upload.chunk');
    Route::post('/{upload}/complete', [ImageUploadController::class, 'completeUpload'])->name('upload.complete');
    Route::get('/{upload}/progress', [ImageUploadController::class, 'getUploadProgress'])->name('upload.progress');
    Route::post('/link-to-product', [ImageUploadController::class, 'linkImageToProduct'])->name('upload.link-to-product');
});


// Add this route for simple image uploads
// Route::post('/upload/simple', function (\Illuminate\Http\Request $request) {
//     $request->validate([
//         'file' => 'required|image|max:102400', // 100MB
//     ]);
    
//     try {
//         // Generate unique filename
//         $filename = uniqid() . '_' . $request->file('file')->getClientOriginalName();
        
//         // Store file
//         $path = $request->file('file')->storeAs('images', $filename, 'public');
        
//         // Create upload record
//         $upload = \App\Models\Upload::create([
//             'filename' => $filename,
//             'original_name' => $request->file('file')->getClientOriginalName(),
//             'mime_type' => $request->file('file')->getMimeType(),
//             'file_size' => $request->file('file')->getSize(),
//             'total_chunks' => 1,
//             'uploaded_chunks' => 1,
//             'status' => 'completed',
//         ]);
        
//         // Create image record
//         $image = \App\Models\Image::create([
//             'upload_id' => $upload->id,
//             'filename' => $filename,
//             'original_name' => $request->file('file')->getClientOriginalName(),
//             'mime_type' => $request->file('file')->getMimeType(),
//             'file_size' => $request->file('file')->getSize(),
//             'checksum' => md5_file($request->file('file')->path()),
//             'disk' => 'public',
//             'path' => $path,
//         ]);
        
//         // Process image variants (if you have the service)
//         if (class_exists(\App\Services\ImageProcessingService::class)) {
//             app(\App\Services\ImageProcessingService::class)->processImage($image, $request->file('file')->path());
//         }
        
//         return response()->json([
//             'success' => true,
//             'image' => [
//                 'id' => $image->id,
//                 'filename' => $image->filename,
//                 'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($path),
//             ]
//         ]);
        
//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// })->name('upload.simple');

Route::post('/upload/simple', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'file' => 'required|image|max:102400', // 100MB
    ]);
    
    try {
        // Generate unique filename
        $filename = uniqid() . '_' . time() . '_' . $request->file('file')->getClientOriginalName();
        
        // Store file in storage/app/public/images
        $path = $request->file('file')->storeAs('images', $filename, 'public');
        
        // Create upload record
        $upload = \App\Models\Upload::create([
            'filename' => $filename,
            'original_name' => $request->file('file')->getClientOriginalName(),
            'mime_type' => $request->file('file')->getMimeType(),
            'file_size' => $request->file('file')->getSize(),
            'total_chunks' => 1,
            'uploaded_chunks' => 1,
            'status' => 'completed',
        ]);
        
        // Create image record
        $image = \App\Models\Image::create([
            'upload_id' => $upload->id,
            'filename' => $filename,
            'original_name' => $request->file('file')->getClientOriginalName(),
            'mime_type' => $request->file('file')->getMimeType(),
            'file_size' => $request->file('file')->getSize(),
            'checksum' => md5_file($request->file('file')->path()),
            'disk' => 'public',
            'path' => $path,
        ]);
        
        // Process image variants
        if (class_exists(\App\Services\ImageProcessingService::class)) {
            $imageProcessingService = app(\App\Services\ImageProcessingService::class);
            $imageProcessingService->processImage($image, $request->file('file')->path());
            
            // Get the 512px variant URL for display
            $imageUrl = $imageProcessingService->getImageUrl($image, '512px');
        } else {
            // Fallback to original image URL
            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        }
        
        return response()->json([
            'success' => true,
            'image' => [
                'id' => $image->id,
                'filename' => $image->filename,
                'url' => $imageUrl,
            ]
        ]);
        
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Upload error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Upload failed: ' . $e->getMessage()
        ], 500);
    }
})->name('upload.simple');


Route::get('/uploaded-images', function () {
    try {
        $images = \App\Models\Image::with(['variants', 'upload'])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($image) {
                        return [
                            'id' => $image->id,
                            'filename' => $image->filename,
                            'original_name' => $image->original_name,
                            'url' => app(\App\Services\ImageProcessingService::class)->getImageUrl($image, '512px'),
                            'uploaded_at' => $image->created_at->toDateTimeString(),
                            'file_size' => $image->file_size,
                            'variants' => $image->variants->pluck('variant_name')
                        ];
                    });

        return response()->json([
            'success' => true,
            'images' => $images
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
})->name('uploaded.images');


Route::delete('/uploaded-images/{image}', function (\App\Models\Image $image) {
    try {
        // Delete variants from storage
        foreach ($image->variants as $variant) {
            \Illuminate\Support\Facades\Storage::disk($image->disk)->delete($variant->path);
        }
        
        // Delete main image
        \Illuminate\Support\Facades\Storage::disk($image->disk)->delete($image->path);
        
        // Delete database records
        $image->variants()->delete();
        $image->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
})->name('uploaded.images.delete');


Route::get('/test-storage', function () {
    // Check if storage link exists
    $storageLink = public_path('storage');
    $storageExists = file_exists($storageLink);
    $isLink = is_link($storageLink);
    
    // List files in storage
    $files = \Illuminate\Support\Facades\Storage::disk('public')->files('images');
    
    return response()->json([
        'storage_link_exists' => $storageExists,
        'is_symlink' => $isLink,
        'storage_path' => $storageLink,
        'files_in_storage' => $files,
        'public_urls' => array_map(function($file) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($file);
        }, $files)
    ]);
});