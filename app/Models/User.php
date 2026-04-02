<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles;

    protected $table = 'users';

    // protected $guarded = [];

    protected $fillable = [
        'name',
        'email',
        'username',
        'website_active',
        'referral_code',
        'password',
        'original_password',
        'phone',
        'is_active',
        'logo',
        'created_by_id',
        'ip_address',
        'gst_number',
        'pancard',
        'available_qr',
        'total_qr',
        'otp_code',
        'otp_expires_at',
        'role_id',
        'is_admin_company',
        'address',
        'admin_company_id',
        'media_id',
    ];


    /**
     * Get the user who referred this user
     */
    public function referrer()
    {
        return $this->hasOneThrough(
            User::class,
            UserReferral::class,
            'user_id',      // Foreign key on user_referrals table
            'id',           // Foreign key on users table
            'id',           // Local key on users table
            'referrer_id'   // Local key on user_referrals table
        );
    }

    /**
     * Get the referral record for this user
     */
    public function referralRecord()
    {
        return $this->hasOne(UserReferral::class, 'user_id');
    }

    /**
     * Get all users referred by this user
     */
    public function referrals()
    {
        return $this->hasManyThrough(
            User::class,
            UserReferral::class,
            'referrer_id',  // Foreign key on user_referrals table
            'id',           // Foreign key on users table
            'id',           // Local key on users table
            'user_id'       // Local key on user_referrals table
        );
    }

    /**
     * Get all referral records where this user is the referrer
     */
    public function referralsMade()
    {
        return $this->hasMany(UserReferral::class, 'referrer_id');
    }


    public function company()
    {
        return $this->hasOne(CompanyTest::class, 'created_by_id', 'id');
    }

    public function standardUser()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function userRole()
    {
        return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id');
    }

    public function media()
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    public function getThumbnailAttribute()
    {
        if ($this->media) {
            return $this->media->src_url;
        }

        if ($this->company && $this->company->logo) {
            $logo = $this->company->logo;
            if (filter_var($logo, FILTER_VALIDATE_URL)) {
                return $logo;
            }
            return asset($logo);
        }

        return null;
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function landingPage()
    {
        return $this->hasOne(UserLandingPage::class);
    }

    /**
     * Get the user website URL: domain/username
     */
    public function getWebsiteUrlAttribute(): string
    {
        if ($this->username) {
            return route('user.landing', $this->username);
        }
        return url('client/' . $this->id . '/products');
    }

    /**
     * get shop model for this user.
     */
    public function shop()
    {
        return $this->hasOne(Shop::class, 'user_id', 'id');
    }

    /**
     * get my shop model for this user.
     */
    public function myShop()
    {
        return $this->belongsTo(Shop::class, 'shop_id', 'id');
    }
}
