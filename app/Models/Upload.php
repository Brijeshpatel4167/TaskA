<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'original_name',
        'mime_type',
        'file_size',
        'checksum',
        'total_chunks',
        'uploaded_chunks',
        'status',
        'chunks_metadata',
        'user_id'
    ];

    protected $casts = [
        'chunks_metadata' => 'array',
        'file_size' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function getUploadProgress(): float
    {
        if ($this->total_chunks === 0) {
            return 0;
        }

        return ($this->uploaded_chunks / $this->total_chunks) * 100;
    }
}
