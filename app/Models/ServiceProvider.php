<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProvider extends Model
{
    protected $fillable = ['service_id','name','monthly_price'];

    public function service() { return $this->belongsTo(Service::class); }
    public function circles() { return $this->hasMany(ServiceCircle::class); }
}
