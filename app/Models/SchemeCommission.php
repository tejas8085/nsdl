<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemeCommission extends Model
{
    protected $fillable = [
        'scheme_id','transaction_type','from_amount','to_amount','commission_type','value'
    ];

    public function scheme() {
        return $this->belongsTo(Scheme::class);
    }
}
