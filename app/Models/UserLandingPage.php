<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLandingPage extends Model
{
    protected $fillable = [
        'user_id',
        'hero_title',
        'hero_subtitle',
        'hero_description',
        'hero_cta_text',
        'about_title',
        'about_description',
        'stat1_number',
        'stat1_label',
        'stat2_number',
        'stat2_label',
        'stat3_number',
        'stat3_label',
        'contact_title',
        'contact_description',
        'primary_color',
        'seller_image',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
