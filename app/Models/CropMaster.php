<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CropMaster extends Model
{
    use HasFactory;

    public $table = 'crop_master';

    public $fillable = [
        'name',
        'uuid',
        'user_id',
        'product_id',
        'category_id',
        'type',
        'description',
        'thumbnail',
        'created_by',
        'created_by_id',
        'ip_address',
        'start_date',
        'end_date',
        'old_qr_number',
    ];

    public function thumbnailUrl()
    {
        $firstMedia = $this->medias->first();
        if ($firstMedia && $firstMedia->additional_thumbnail && Storage::exists($firstMedia->additional_thumbnail)) {
            return Storage::url($firstMedia->additional_thumbnail);
        }

        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : asset('default/default.jpg');
    }

    /**
     * Get the medias for the product.
     */
    public function medias(): HasMany
    {
        return $this->hasMany(CropImage::class, 'crop_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function cropQrLanguages(): HasMany
    {
        return $this->hasMany(CropQrLanguage::class, 'crop_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /**
     * Generate thumbnails for the medias.
     */
    public function thumbnails(): Collection
    {
        $thumbnails = collect([]);

        if (request()->is('api/*')) {
            if ($this->videoMedia && $this->videoMedia->type == 'file' && Storage::exists($this->videoMedia->src)) {
                $thumbnails[] = (object) [
                    'id' => $this->videoMedia->id,
                    'thumbnail' => null,
                    'url' => Storage::url($this->videoMedia->src),
                    'type' => $this->videoMedia->type,
                ];
            } elseif ($this->videoMedia && $this->videoMedia->type != 'file' && $this->videoMedia->src != null) {
                $thumbnails[] = (object) [
                    'id' => $this->videoMedia->id,
                    'thumbnail' => null,
                    'url' => $this->videoMedia->src,
                    'type' => $this->videoMedia->type,
                ];
            }

            $thumbnails[] = (object) [
                'id' => $this->media?->id,
                'thumbnail' => $this->thumbnail,
                'url' => null,
                'type' => 'image',
            ];
        }

        foreach ($this->medias as $media) {
            $thumbnail = asset('default/default.jpg');
            if ($media && Storage::exists($media->additional_thumbnail)) {
                $thumbnail = Storage::url($media->additional_thumbnail);
            }
            $thumbnails[] = (object) [
                'id' => $media?->id,
                'thumbnail' => $thumbnail,
                'url' => null,
                'type' => 'image',
            ];
        }

        return $thumbnails;
    }

    /**
     * Generate additional thumbnails for the medias.
     */
    public function additionalThumbnails(): Collection
    {
        $thumbnails = collect([]);
        foreach ($this->medias as $media) {
            $thumbnail = asset('default/default.jpg');
            if ($media && Storage::exists($media->additional_thumbnail)) {
                $thumbnail = Storage::url($media->additional_thumbnail);
            }
            $thumbnails[] = (object) [
                'id' => $media?->id,
                'thumbnail' => $thumbnail,
            ];
        }

        return $thumbnails;
    }
}
