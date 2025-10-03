<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class Produits extends Model
{
    //

    public $table = "produits";
    protected $primaryKey = "id";
    public $incrementing = true;



    protected $fillable = [
        'ref',
        'title',
        'title2',
        'description',
        'img',
        'prix_produit',
        'stock',
        'categorie_id',
        'marque_id',
        'statut_id',
        'created_by',
        'created_at',
    ];

    /**
     * The "booted" method of the model.
     */
    public static function boot()
    {
        parent::boot();


        self::creating(function ($model) {
            $obj = new Produits();
            $model->ref = IdGenerator::generate(['table' => $obj->table, 'field' => 'ref', 'length' => 10, 'prefix' => 'PR', 'reset_on_prefix_change' => true]);
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function get_categorie()
    {
        return $this->belongsTo(Categories::class, 'categorie_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function get_marque()
    {
        return $this->belongsTo(Marques::class, 'marque_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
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

