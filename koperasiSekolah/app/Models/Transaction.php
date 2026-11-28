<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function paymentAttempts()
    {
        return $this->hasMany(TransactionPaymentAttempt::class);
    }

    public function getStatusAttribute(): ?string
    {
        return $this->payment_status;
    }
}