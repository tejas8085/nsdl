<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndUserOnboardingDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'end_user_onboarding_id',
        'document_type',
        'status',
        'remark',
        'verified_by',
        'verified_at',
    ];

    // Relationship: each document belongs to one onboarding
    public function onboarding()
    {
        return $this->belongsTo(EndUserOnboarding::class, 'end_user_onboarding_id');
    }
}
