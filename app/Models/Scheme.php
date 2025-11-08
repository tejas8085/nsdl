<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
   protected $fillable = ['name','category'];


   public function commissions() {
    return $this->hasMany(SchemeCommission::class);
}

}


