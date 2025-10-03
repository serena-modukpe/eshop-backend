<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profils extends Model
{
    //
    use HasFactory;

    public $table = "profils";
    protected $primaryKey = "id";
    public $incrementing = true;

    protected $fillable = ["libelle", "description", "created_by", "updated_by"];

    public function get_statut()
    {
        return $this->belongsTo(Statuts::class, 'statut_id');
    }

    public function get_created_by()
    {
        return $this->belongsTo(Utilisateurs::class, 'created_by');
    }

    public function get_updated_by()
    {
        return $this->belongsTo(Utilisateurs::class, 'updated_by');
    }
}
