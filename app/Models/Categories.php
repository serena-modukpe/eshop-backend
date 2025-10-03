<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    //
    public $table = "categories";
    protected $primaryKey = "id";
    public $incrementing = true;
}
