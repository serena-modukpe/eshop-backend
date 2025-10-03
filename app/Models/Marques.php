<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marques extends Model
{
    //
    public $table = "marques";
    protected $primaryKey = "id";
    public $incrementing = true;
}
