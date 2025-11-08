<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'model', 'model_id', 'url', 'ip', 'user_agent'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
