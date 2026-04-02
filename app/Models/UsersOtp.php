<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersOtp extends Model
{
    use HasFactory;

    protected $table = 'users_otp';

    protected $fillable = [
        'email',
        'otp_code',
        'otp_expires_at',
        'purpose',
    ];
}