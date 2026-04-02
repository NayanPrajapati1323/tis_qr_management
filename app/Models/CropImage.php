<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CropImage extends Model
{
    use HasFactory;

    public $table = 'crop_images';

    protected $fillable = [
        'crop_id',
        'additional_thumbnail',
        'name',
    ];

    /**
     * Get the crop that owns the image.
     */
    public function crop()
    {
        return $this->belongsTo(CropMaster::class, 'crop_id');
    }
}
