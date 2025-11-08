<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'title',
        'description',
        'target_roles',
        'type',
        'status',
        'start_time',
        'end_time'
    ];

    protected $casts = [
        'target_roles' => 'array',
        'type' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Check if the alert is currently active (based on status and schedule)
     */
    public function isActive()
    {
        $now = now();
        return $this->status === 'active' &&
               (!$this->start_time || $this->start_time <= $now) &&
               (!$this->end_time || $this->end_time >= $now);
    }
}
