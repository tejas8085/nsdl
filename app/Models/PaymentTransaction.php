<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;
protected $fillable = [
    'user_id',
    'service_name',
    'amount',
    'razorpay_order_id',
    'razorpay_payment_id',
    'tpipay_order_id',
    'status',
    'invoice_path',
    'approved_at',
];


    // 🔹 Define relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
