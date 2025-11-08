<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Api extends Model
{
   protected $fillable = [
        'name','code','display_name','url','token','password',
        'optional_1','optional_2','optional_3'
    ];
}
