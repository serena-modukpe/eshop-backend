<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilsUtilisateurs extends Model
{
    //

    use HasFactory;

    public $table = "profils_utilisateurs";
    protected $primaryKey = "id";
    public $incrementing = true;


    /**
     * @var array
     */
    protected $fillable = ['profil_id', 'utilisateur_id', 'created_at', 'updated_at'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function get_profil()
    {
        return $this->belongsTo(Profils::class, 'profil_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function get_utilisateur()
    {
        return $this->belongsTo(Utilisateurs::class, 'utilisateur_id');
    }
}
