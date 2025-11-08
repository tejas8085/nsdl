<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name','slug','description','monthly_price','parent_id','active'];

    public function parent() { return $this->belongsTo(Service::class,'parent_id'); }
    public function children() { return $this->hasMany(Service::class,'parent_id'); }
    public function providers() { return $this->hasMany(ServiceProvider::class); }


    
}
