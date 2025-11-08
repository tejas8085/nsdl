<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCircle extends Model
{
    protected $fillable = ['service_provider_id','name','monthly_price'];

    public function provider() { return $this->belongsTo(ServiceProvider::class,'service_provider_id'); }
    public function slabs() { return $this->hasMany(ServiceSlab::class); }
}
