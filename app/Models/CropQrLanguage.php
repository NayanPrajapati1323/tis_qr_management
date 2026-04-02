<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CropQrLanguage extends Model
{
    use HasFactory;

    public $table = 'crop_qr_languages';

    protected $fillable = [
        'crop_id',
        'language_id',
        'content',
        'ip_address',
    ];

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }
}
