<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriquesConnexions extends Model
{
    //

     public $table = "historiques_connexions";
    protected $primaryKey = "id";
    public $incrementing = true;


    public function get_created_by()
    {
        return $this->belongsTo(Utilisateurs::class, 'created_by');
    }

    public function get_statut()
    {
        return $this->belongsTo(Statuts::class, 'statut_id');
    }
}
