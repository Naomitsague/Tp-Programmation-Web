<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Categorie;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits
     * Gestion :
     *  - filtre par catégorie
     *  - récupération de tous les produits (sans pagination)
     */
    public function index(Request $request)
    {
        $categorie = null;

        if ($request->has('categorie_id')) {
            $categorie = Categorie::find($request->categorie_id);
            $produits = Produit::with('images', 'categorie')
                        ->where('categorie_id', $request->categorie_id)
                        ->get(); // récupère tous les produits de cette catégorie
        } else {
            $produits = Produit::with('images', 'categorie')->get(); // récupère tous les produits
        }

        return view('products.index', [
            'produits'  => $produits,
            'categorie' => $categorie,
            'static'    => false // mode dynamique
        ]);
    }

    /**
     * Affiche le détail d'un produit
     */
    public function show($id)
    {
        $produit = Produit::with('images', 'categorie')->findOrFail($id);

        return view('products.show', compact('produit'));
    }
}
