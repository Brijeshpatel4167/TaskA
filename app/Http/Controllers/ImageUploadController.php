<?php

namespace App\Http\Controllers;

use App\Services\ChunkedUploadService;
use App\Models\Upload;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImageUploadController extends Controller
{
    public function __construct(
        private ChunkedUploadService $uploadService
    ) {}

    public function initUpload(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
            'originalName' => 'required|string',
            'mimeType' => 'required|string',
            'fileSize' => 'required|integer|min:1',
            'totalChunks' => 'required|integer|min:1',
            'checksum' => 'nullable|string',
        ]);

        $upload = $this->uploadService->initUpload(
            $request->filename,
            $request->originalName,
            $request->mimeType,
            $request->fileSize,
            $request->totalChunks,
            $request->checksum
        );

        return response()->json([
            'upload_id' => $upload->id,
            'status' => 'initialized',
        ]);
    }

    public function uploadChunk(Request $request, Upload $upload)
    {
        $request->validate([
            'chunk' => 'required|file',
            'chunkIndex' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $upload) {
            $this->uploadService->uploadChunk(
                $upload,
                $request->file('chunk'),
                $request->chunkIndex
            );
        });

        return response()->json([
            'upload_id' => $upload->id,
            'chunk_index' => $request->chunkIndex,
            'progress' => $this->uploadService->getUploadProgress($upload),
        ]);
    }

    public function completeUpload(Request $request, Upload $upload)
    {
        $request->validate([
            'checksum' => 'nullable|string',
        ]);

        try {
            $image = DB::transaction(function () use ($upload, $request) {
                return $this->uploadService->completeUpload(
                    $upload,
                    $request->checksum
                );
            });

            return response()->json([
                'success' => true,
                'image' => [
                    'id' => $image->id,
                    'filename' => $image->filename,
                    'original_name' => $image->original_name,
                    'url' => app(\App\Services\ImageProcessingService::class)->getImageUrl($image),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUploadProgress(Upload $upload)
    {
        return response()->json(
            $this->uploadService->getUploadProgress($upload)
        );
    }

    public function linkImageToProduct(Request $request)
    {
        $request->validate([
            'product_sku' => 'required|string',
            'image_id' => 'required|exists:images,id',
            'set_as_primary' => 'boolean',
        ]);

        $product = \App\Models\Product::where('sku', $request->product_sku)->firstOrFail();
        $image = Image::findOrFail($request->image_id);

        $importService = app(ProductImportService::class);
        
        if ($request->set_as_primary) {
            $importService->setPrimaryImage($product, $image);
        } else {
            if (!$product->images()->where('image_id', $image->id)->exists()) {
                $product->images()->attach($image->id);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Image linked to product successfully',
        ]);
    }
}