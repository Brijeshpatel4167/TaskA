<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_id',
        'variant_name',
        'filename',
        'path',
        'width',
        'height',
        'file_size'
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}