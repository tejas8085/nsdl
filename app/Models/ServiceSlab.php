<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceSlab extends Model
{
    protected $fillable = ['service_circle_id','min','max','type','value'];

    public function circle() { return $this->belongsTo(ServiceCircle::class,'service_circle_id'); }
}
