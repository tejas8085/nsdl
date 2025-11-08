<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EsignRequest extends Model
{
    protected $fillable = [
        'user_id','document_id','sign_url','status','callback_token','signed_path','meta'
    ];

    protected $casts = ['meta' => 'array'];

    public function user() { return $this->belongsTo(User::class); }
}
