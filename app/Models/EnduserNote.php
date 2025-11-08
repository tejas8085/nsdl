<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EnduserNote extends Model
{
    use HasFactory;

    protected $fillable = ['enduser_id', 'contacted_by', 'description'];

    public function enduser()
    {
        return $this->belongsTo(User::class, 'enduser_id');
    }

    // Accessor for created_at in IST
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->timezone('Asia/Kolkata');
    }

    // Optional: accessor for updated_at if needed
    public function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->timezone('Asia/Kolkata');
    }
}
