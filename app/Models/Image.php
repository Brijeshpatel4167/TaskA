<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'upload_id',
        'filename',
        'original_name',
        'mime_type',
        'file_size',
        'checksum',
        'disk',
        'path'
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }

    public function variants()
    {
        return $this->hasMany(ImageVariant::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_images')
            ->withTimestamps();
    }

    public function getVariant(string $name): ?ImageVariant
    {
        return $this->variants()->where('variant_name', $name)->first();
    }
}
