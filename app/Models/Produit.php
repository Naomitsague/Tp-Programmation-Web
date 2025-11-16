<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    // Assurez-vous que le nom de la table correspond à votre schéma
    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'categorie_id',
        'sous_categorie_id',
        // Ajoutez d'autres champs si nécessaire
    ];

    /**
     * Relation vers la table produit_images (un produit a plusieurs images).
     */
    public function images()
    {
        // Assurez-vous que 'produit_id' est bien la clé étrangère dans la table 'produit_images'
        return $this->hasMany(ProduitImage::class, 'produit_id');
    }

    /**
     * Relation vers la catégorie (si vous en avez besoin pour le nom dans la vue).
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }
}