<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnduserNotes extends Model
{
    use HasFactory;

    // If your table name is NOT the default plural ("enduser_notes"), specify it:
    protected $table = 'user_notes_log'; // <-- only if you created the table with this name

    protected $fillable = [
        'enduser_id',
        'subject',
        'description',
        'created_by',
    ];

    public function enduser()
    {
        return $this->belongsTo(User::class, 'enduser_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
