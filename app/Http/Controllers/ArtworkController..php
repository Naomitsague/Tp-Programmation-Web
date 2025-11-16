<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    /**
     * Affiche la liste paginée de tous les produits (œuvres d'art).
     */
    public function index()
    {
        // Récupère les produits, charge la relation 'images' pour éviter le problème N+1
        // et ajoute la pagination (12 produits par page).
        $produits = Produit::with('images')
                            ->orderBy('created_at', 'desc') // Afficher les plus récents en premier
                            ->paginate(12);

        // Vous pouvez laisser $categorie à null pour une page 'Tous les Produits'
        // ou la définir si vous affichez une catégorie spécifique.
        $categorie = null;

        return view('produit', compact('produits', 'categorie'));
    }

    /**
     * Affiche une liste de produits filtrée par catégorie.
     * (Non implémenté ici, mais c'est la structure)
     */
    // public function showByCategory($categoryId)
    // {
    //     // Logique pour filtrer ici
    // }
}