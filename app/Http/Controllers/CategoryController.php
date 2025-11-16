<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Categorie;

class CategoryController extends Controller
{
    // Affiche les produits d'une catégorie
    public function show($id)
    {
        $categorie = Categorie::with('produits.images')->findOrFail($id);
        $produits = $categorie->produits()->paginate(9); // pagination
        return view('categories.show', compact('categorie', 'produits'));
    }
}
