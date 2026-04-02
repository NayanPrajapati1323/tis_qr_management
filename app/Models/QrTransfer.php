<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_company_id',
        'to_company_id',
        'quantity',
        'price',
        'status',
        'notes',
        'payment_proof',
        'rejected_reason',
    ];

    public function fromCompany()
    {
        return $this->belongsTo(User::class, 'from_company_id');
    }

    public function toCompany()
    {
        return $this->belongsTo(User::class, 'to_company_id');
    }
}