<?php

namespace App\Services;

use App\Models\Upload;
use App\Models\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChunkedUploadService
{
    protected string $chunksDisk = 'local';
    protected string $chunksPath = 'chunks';

    public function initUpload(string $filename, string $originalName, string $mimeType, int $fileSize, int $totalChunks, ?string $checksum = null): Upload
    {
        return Upload::create([
            'filename' => $filename,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'checksum' => $checksum,
            'total_chunks' => $totalChunks,
            'uploaded_chunks' => 0,
            'status' => 'uploading',
            'chunks_metadata' => [],
        ]);
    }

    public function uploadChunk(Upload $upload, UploadedFile $chunk, int $chunkIndex): bool
    {
        $chunkFilename = $this->generateChunkFilename($upload, $chunkIndex);
        
        // Store chunk
        $chunk->storeAs($this->chunksPath, $chunkFilename, $this->chunksDisk);
        
        // Update upload progress
        $chunksMetadata = $upload->chunks_metadata ?? [];
        $chunksMetadata[$chunkIndex] = [
            'filename' => $chunkFilename,
            'size' => $chunk->getSize(),
            'uploaded_at' => now()->toISOString(),
        ];
        
        $upload->update([
            'uploaded_chunks' => $upload->uploaded_chunks + 1,
            'chunks_metadata' => $chunksMetadata,
        ]);
        
        return true;
    }

    public function completeUpload(Upload $upload, string $expectedChecksum = null): Image
    {
        // Validate all chunks are uploaded
        if ($upload->uploaded_chunks !== $upload->total_chunks) {
            throw new \Exception('Not all chunks have been uploaded');
        }
        
        // Reassemble file
        $tempFilePath = $this->reassembleFile($upload);
        
        // Validate checksum if provided
        if ($expectedChecksum) {
            $actualChecksum = md5_file($tempFilePath);
            if ($actualChecksum !== $expectedChecksum) {
                unlink($tempFilePath);
                throw new \Exception("Checksum mismatch. Expected: {$expectedChecksum}, Got: {$actualChecksum}");
            }
        }
        
        // Create image record
        $image = Image::create([
            'upload_id' => $upload->id,
            'filename' => $upload->filename,
            'original_name' => $upload->original_name,
            'mime_type' => $upload->mime_type,
            'file_size' => $upload->file_size,
            'checksum' => $expectedChecksum ?? md5_file($tempFilePath),
            'disk' => 'public',
            'path' => "images/{$upload->filename}",
        ]);
        
        // Process image variants
        app(ImageProcessingService::class)->processImage($image, $tempFilePath);
        
        // Update upload status
        $upload->update([
            'status' => 'completed',
            'checksum' => $expectedChecksum ?? md5_file($tempFilePath),
        ]);
        
        // Clean up chunks
        $this->cleanupChunks($upload);
        
        return $image;
    }

    protected function reassembleFile(Upload $upload): string
    {
        $tempFilePath = tempnam(sys_get_temp_dir(), 'upload_');
        $tempFile = fopen($tempFilePath, 'wb');
        
        try {
            for ($i = 0; $i < $upload->total_chunks; $i++) {
                $chunkFilename = $upload->chunks_metadata[$i]['filename'] ?? $this->generateChunkFilename($upload, $i);
                $chunkPath = "{$this->chunksPath}/{$chunkFilename}";
                
                if (!Storage::disk($this->chunksDisk)->exists($chunkPath)) {
                    throw new \Exception("Missing chunk: {$chunkFilename}");
                }
                
                $chunkContent = Storage::disk($this->chunksDisk)->get($chunkPath);
                fwrite($tempFile, $chunkContent);
            }
        } finally {
            fclose($tempFile);
        }
        
        return $tempFilePath;
    }

    protected function generateChunkFilename(Upload $upload, int $chunkIndex): string
    {
        return "{$upload->filename}.part{$chunkIndex}";
    }

    protected function cleanupChunks(Upload $upload): void
    {
        for ($i = 0; $i < $upload->total_chunks; $i++) {
            $chunkFilename = $upload->chunks_metadata[$i]['filename'] ?? $this->generateChunkFilename($upload, $i);
            $chunkPath = "{$this->chunksPath}/{$chunkFilename}";
            
            if (Storage::disk($this->chunksDisk)->exists($chunkPath)) {
                Storage::disk($this->chunksDisk)->delete($chunkPath);
            }
        }
    }

    public function getUploadProgress(Upload $upload): array
    {
        return [
            'uploaded_chunks' => $upload->uploaded_chunks,
            'total_chunks' => $upload->total_chunks,
            'percentage' => $upload->getUploadProgress(),
            'status' => $upload->status,
        ];
    }
}