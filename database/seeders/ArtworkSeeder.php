<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArtworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        // ====================================================================
        // 1. DESSINS DE BEAUX ARTS (Categorie ID 3)
        // ====================================================================

        // --- 1.1. Dessin de Portrait (Sous-catégorie 7) ---
        // IDs Produits : 76 à 97
        $dessin_portrait_products = [
            // id 76
            ['nom' => 'Portrait enfant', 'description' => 'Dessin de portrait par John Matos Crash. Style: couleur. Dimensions: 30 × 40 cm.', 'prix' => 20000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 77
            ['nom' => 'Enfant nature', 'description' => 'Dessin de portrait par Barbara Kroll. Style: couleur. Dimensions: 64 × 49 cm.', 'prix' => 4000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 78
            ['nom' => 'Œil', 'description' => 'Dessin de portrait par Reinaldo Chavez. Style: réaliste. Dimensions: 16 × 11 cm.', 'prix' => 12500, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 79
            ['nom' => 'Portrait femme', 'description' => 'Dessin de portrait par Kirill Postovit. Style: réaliste. Dimensions: 50 × 71 cm.', 'prix' => 7000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 80
            ['nom' => 'Portrait admiratif', 'description' => 'Dessin de portrait par Frédéric Bruly Bouabré. Style: couleur. Dimensions: 15 × 11 cm.', 'prix' => 8000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 81
            ['nom' => 'Le photographe', 'description' => 'Dessin de portrait par Gabrielle Rul. Style: réaliste. Dimensions: 21 × 29 cm.', 'prix' => 15000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 82
            ['nom' => 'Lèvres', 'description' => 'Dessin de portrait par Marie Dubois. Style: réaliste. Dimensions: 30 × 40 cm.', 'prix' => 10000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 83
            ['nom' => 'Visage abstrait', 'description' => 'Dessin de portrait par Sophie Martin. Style: abstrait. Dimensions: 42 × 30 cm.', 'prix' => 12000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 84
            ['nom' => 'Lèvre milieu', 'description' => 'Dessin de portrait par Sophie Martin. Style: réaliste. Dimensions: 42 × 30 cm.', 'prix' => 10000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 85
            ['nom' => 'Visage persuasif', 'description' => 'Dessin de portrait par Sophie Martin. Style: couleur. Dimensions: 42 × 30 cm.', 'prix' => 5000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 86
            ['nom' => 'Femme tatouée', 'description' => 'Dessin de portrait par Sophie Martin. Style: couleur. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            ['nom' => 'Masque', 'description' => 'Dessin de portrait par Sophie Martin. Style: couleur. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 88
            ['nom' => 'Portrait d\'histoire', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 89
            ['nom' => 'Kids', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 90
            ['nom' => 'Femme NB', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 91
            ['nom' => 'Dessin de face', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 92
            ['nom' => 'Portrait homme', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 93
            ['nom' => 'Homme NB', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 94
            ['nom' => 'Dessin Bob Marley', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 95
            ['nom' => 'Dessin abstrait', 'description' => 'Dessin de portrait par Sophie Martin. Style: abstrait. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 96
            ['nom' => 'Figure africaine (1)', 'description' => 'Dessin de portrait par Sophie Martin. Style: noir-blanc. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            // id 97
            ['nom' => 'Figure africaine (2)', 'description' => 'Dessin de portrait par Sophie Martin. Style: couleur. Dimensions: 42 × 30 cm.', 'prix' => 9000, 'categorie_id' => 3, 'sous_categorie_id' => 7, 'created_at' => $now, 'updated_at' => $now],
        ];

        // --- 1.2. Dessin de Rue (Sous-catégorie 8) ---
        // IDs Produits : 98 à 110
        $dessin_rue_products = [
            // id 98
            ['nom' => 'Matin sur Douala', 'description' => 'Dessin de rue par Joseph Etoundi. Technique: estampe. Dimensions: 60 × 80 cm.', 'prix' => 245000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 99
            ['nom' => 'Rue des Artisans', 'description' => 'Dessin de rue par Clarisse Ndongo. Technique: sérigraphie. Dimensions: 50 × 70 cm.', 'prix' => 185000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 100
            ['nom' => 'Marché Central', 'description' => 'Dessin de rue par Amina Kamara. Technique: lithographie. Dimensions: 70 × 90 cm.', 'prix' => 395000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 101
            ['nom' => 'Crépuscule Urbain', 'description' => 'Dessin de rue par Pierre Nkomo. Technique: estampe. Dimensions: 40 × 60 cm.', 'prix' => 165000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 102
            ['nom' => 'Ruelle des Fleurs', 'description' => 'Dessin de rue par Claire Mbarga. Technique: gravure. Dimensions: 55 × 75 cm.', 'prix' => 310000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 103
            ['nom' => 'Vieille Rue de Yaoundé', 'description' => 'Dessin de rue par David Essono. Technique: estampe. Dimensions: 45 × 65 cm.', 'prix' => 195000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 104
            ['nom' => 'Boulevard du Soleil', 'description' => 'Dessin de rue par Isabelle Fotso. Technique: sérigraphie. Dimensions: 60 × 80 cm.', 'prix' => 275000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 105
            ['nom' => 'Ronde des Moto-Taxis', 'description' => 'Dessin de rue par Thomas Onana. Technique: lithographie. Dimensions: 50 × 70 cm.', 'prix' => 225000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 106
            ['nom' => 'Matin Pluvieux', 'description' => 'Dessin de rue par Marie Ngono. Technique: estampe. Dimensions: 70 × 90 cm.', 'prix' => 365000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 107
            ['nom' => 'Café du Carrefour', 'description' => 'Dessin de rue par Léa Tchoumba. Technique: estampe. Dimensions: 55 × 75 cm.', 'prix' => 285000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 108
            ['nom' => 'Soirée à Bonapriso', 'description' => 'Dessin de rue par Marc Atangana. Technique: sérigraphie. Dimensions: 65 × 85 cm.', 'prix' => 335000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 109
            ['nom' => 'Rue des Potiers', 'description' => 'Dessin de rue par Nadège Manga. Technique: lithographie. Dimensions: 50 × 70 cm.', 'prix' => 215000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            // id 110
            ['nom' => 'Ambiance du Quartier', 'description' => 'Dessin de rue par Paul Bekolo. Technique: estampe. Dimensions: 50 × 70 cm.', 'prix' => 255000, 'categorie_id' => 3, 'sous_categorie_id' => 8, 'created_at' => $now, 'updated_at' => $now],
        ];

        // --- 1.3. Dessin à Eau (Sous-catégorie 9) ---
        // IDs Produits : 111 à 125
        $dessin_eau_products = [
            // id 111
            ['nom' => 'Esquisse Moderne', 'description' => 'Dessin au fusain de Stanley Kustamin. Technique: Dessin à eau.', 'prix' => 15000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 112
            ['nom' => 'Abstraction Bleue', 'description' => 'Oeuvre numérique de Susan Wilkinson. Technique: Dessin à eau.', 'prix' => 22000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 113
            ['nom' => 'Formes Géométriques', 'description' => 'Dessin abstrait de Susan Wilkinson. Technique: Dessin à eau.', 'prix' => 18000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 114
            ['nom' => 'Composition Rose', 'description' => 'Design minimaliste par Susan Wilkinson. Technique: Dessin à eau.', 'prix' => 19500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 115
            ['nom' => 'Palette Pastel', 'description' => 'Couleurs douces de Susan Wilkinson. Technique: Dessin à eau.', 'prix' => 17000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 116
            ['nom' => 'Contraste Vif', 'description' => 'Illustration haute en couleur de Susan Wilkinson. Technique: Dessin à eau.', 'prix' => 21000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 117
            ['nom' => 'Motif Répétitif', 'description' => 'Œuvre de Susan Wilkinson explorant la répétition. Technique: Dessin à eau.', 'prix' => 16500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 118
            ['nom' => 'Vieille Carte I', 'description' => 'Collection de la New York Public Library. Technique: Dessin à eau.', 'prix' => 11000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 119
            ['nom' => 'Illustration Botanique', 'description' => 'Planche d\'herbier de la NY Public Library. Technique: Dessin à eau.', 'prix' => 13500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 120
            ['nom' => 'Lavis Architectural', 'description' => 'Dessin d\'architecture de la NY Public Library. Technique: Dessin à eau.', 'prix' => 14000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 121
            ['nom' => 'Faune Exotique', 'description' => 'Gravure d\'animaux de la NY Public Library. Technique: Dessin à eau.', 'prix' => 16000, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 122
            ['nom' => 'Étude d\'Oiseau', 'description' => 'Dessin classique de la NY Public Library. Technique: Dessin à eau.', 'prix' => 12500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 123
            ['nom' => 'Plan Urbain', 'description' => 'Ancien plan de ville de la NY Public Library. Technique: Dessin à eau.', 'prix' => 18500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 124
            ['nom' => 'Fragment Historique', 'description' => 'Document ancien de la NY Public Library. Technique: Dessin à eau.', 'prix' => 9500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            // id 125
            ['nom' => 'Gravure Bleue', 'description' => 'Illustration encre de la NY Public Library. Technique: Dessin à eau.', 'prix' => 14500, 'categorie_id' => 3, 'sous_categorie_id' => 9, 'created_at' => $now, 'updated_at' => $now],
        ];

        // Insertion des produits (assurez-vous que vos IDs de séquence sont correctement configurés ou utilisez `truncate` si nécessaire)
        DB::table('produits')->insert($dessin_portrait_products);
        DB::table('produits')->insert($dessin_rue_products);
        DB::table('produits')->insert($dessin_eau_products);

        // ====================================================================
        // 2. PRODUIT IMAGES
        // ====================================================================

        $produit_images = [
            // Images Dessin de Portrait (IDs 76 à 97)
            ['produit_id' => 76, 'url_image' => 'assets/images/dessin_portrait/enfant_01.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 77, 'url_image' => 'assets/images/dessin_portrait/femme_01.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 78, 'url_image' => 'assets/images/dessin_portrait/femme1_oeil.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 79, 'url_image' => 'assets/images/dessin_portrait/femme2.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 80, 'url_image' => 'assets/images/dessin_portrait/femme3.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 81, 'url_image' => 'assets/images/dessin_portrait/femme4.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 82, 'url_image' => 'assets/images/dessin_portrait/femme4_levre.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 83, 'url_image' => 'assets/images/dessin_portrait/femme5_afrique.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 84, 'url_image' => 'assets/images/dessin_portrait/femme5_levre.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 85, 'url_image' => 'assets/images/dessin_portrait/femme6.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 86, 'url_image' => 'assets/images/dessin_portrait/femme_tatoue1.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 87, 'url_image' => 'assets/images/dessin_portrait/masque.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 88, 'url_image' => 'assets/images/dessin_portrait/nb_enfant1.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 89, 'url_image' => 'assets/images/dessin_portrait/nb_enfant2.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 90, 'url_image' => 'assets/images/dessin_portrait/nb_femme1.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 91, 'url_image' => 'assets/images/dessin_portrait/nb_femme2.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 92, 'url_image' => 'assets/images/dessin_portrait/nb_homme1.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 93, 'url_image' => 'assets/images/dessin_portrait/nb_homme2.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 94, 'url_image' => 'assets/images/dessin_portrait/nb_homme3.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 95, 'url_image' => 'assets/images/dessin_portrait/nb_homme4.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 96, 'url_image' => 'assets/images/dessin_portrait/nb_homme5.jpeg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 97, 'url_image' => 'assets/images/dessin_portrait/femme_04.jpeg', 'created_at' => $now, 'updated_at' => $now],

            // Images Dessin de Rue (IDs 98 à 110)
            ['produit_id' => 98, 'url_image' => 'assets/images/rue1.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 99, 'url_image' => 'assets/images/rue2.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 100, 'url_image' => 'assets/images/rue3.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 101, 'url_image' => 'assets/images/rue4.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 102, 'url_image' => 'assets/images/rue5.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 103, 'url_image' => 'assets/images/rue6.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 104, 'url_image' => 'assets/images/rue7.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 105, 'url_image' => 'assets/images/rue8.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 106, 'url_image' => 'assets/images/rue9.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 107, 'url_image' => 'assets/images/rue10.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 108, 'url_image' => 'assets/images/rue11.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 109, 'url_image' => 'assets/images/rue12.png', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 110, 'url_image' => 'assets/images/rue13.png', 'created_at' => $now, 'updated_at' => $now],

            // Images Dessin à Eau (IDs 111 à 125)
            ['produit_id' => 111, 'url_image' => 'assets/images/stanley-kustamin-OKR8bAiU_sY-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 112, 'url_image' => 'assets/images/susan-wilkinson-HwRiIX60p9M-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 113, 'url_image' => 'assets/images/susan-wilkinson-OeVC4pYLWH4-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 114, 'url_image' => 'assets/images/susan-wilkinson-pYquLiPamPc-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 115, 'url_image' => 'assets/images/susan-wilkinson-Sl1h2dP4cyU-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 116, 'url_image' => 'assets/images/susan-wilkinson-ZqDz4s56h0M-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 117, 'url_image' => 'assets/images/susan-wilkinson-zzzpgcaPMTc-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 118, 'url_image' => 'assets/images/the-new-york-public-library-aN2vUZXy1WY-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 119, 'url_image' => 'assets/images/the-new-york-public-library-B6utjpRWmlw-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 120, 'url_image' => 'assets/images/the-new-york-public-library-_BFkoqX5vN4-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 121, 'url_image' => 'assets/images/the-new-york-public-library-PPLRYRZ8iJM-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 122, 'url_image' => 'assets/images/the-new-york-public-library-Qt3Pf1fNaqs-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 123, 'url_image' => 'assets/images/the-new-york-public-library-Sai6QVPi8Aw-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 124, 'url_image' => 'assets/images/the-new-york-public-library-wtx3HO4amVU-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['produit_id' => 125, 'url_image' => 'assets/images/the-new-york-public-library-zPxCdKcj-PQ-unsplash.jpg', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('produit_images')->insert($produit_images);
    }
}