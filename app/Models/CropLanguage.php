<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CropLanguage extends Model
{
    use HasFactory;

    protected $table = 'crop_languages';

    protected $fillable = [
        'crop_id',
        'language_id',
        'content',
        'ip_address',
    ];

    public function crop()
    {
        return $this->belongsTo(Product::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }
}
