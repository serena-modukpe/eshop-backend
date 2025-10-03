<?php

namespace App\Models;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use App\Models\ProfilsUtilisateurs;
use App\Models\Statuts;

class Utilisateurs extends Authenticatable
{
    //

    use HasFactory, Notifiable, HasApiTokens;

    public $table = "utilisateurs";
    protected $primaryKey = "id";
    public $incrementing = true;

    protected $fillable = [
        'nom',
        'prenoms',
        'email',
        'password',
        'telephone',
        'ville',
        'statut_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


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

    public function get_profil_utilisateur()
    {
        return $this->hasMany(ProfilsUtilisateurs::class, 'utilisateur_id');
    }

    public function isSuperAdmin()
    {
        // Adjust this logic to match your application's super admin identification
        // For example, if you have a 'role' or 'profil_id' field:
        // return $this->role === 'SUPERADMIN';
        // or
        // return $this->profil_id == 1;

        // Placeholder logic (update as needed):
        return $this->get_profil_utilisateur()
                ->whereHas('get_profil', function($q) {
                    $q->where('libelle', 'SUPERADMIN'); // ou 'libelle', selon ta table
                })
                ->exists();
    }

}
