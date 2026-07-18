<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'rent_payment_id',
        'gateway',
        'transaction_id',
        'reference',
        'amount',
        'response',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function rentPayment()
    {
        return $this->belongsTo(RentPayment::class);
    }
}
