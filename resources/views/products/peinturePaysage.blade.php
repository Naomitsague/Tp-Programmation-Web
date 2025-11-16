@extends('layouts.app')

@section('title', 'Peinture Paysage')

@section('content')
<div class="main-container">

    {{-- TITRE --}}
    <h1 class="text-3xl font-bold mb-8 text-center">
        Peinture Paysage
    </h1>

    {{-- BARRE DE RECHERCHE --}}
    <div class="search-bar mb-6">
        <input type="text" class="search-input" placeholder="Rechercher une peinture paysage...">
    </div>

    {{-- GALERIE --}}
    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            {{-- PRODUITS STATIQUES PEINTURE PAYSAGE --}}
            @php
            $produitsPaysage = [
                ['id'=>1,'title'=>"les pyramides d'Egypte",'artist'=>"Sophie Dubois",'price'=>285000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/paysage1.jpg",'detailPage'=>"artwork-detail.html?id=1"],
                ['id'=>2,'title'=>"Horizon d'elephant",'artist'=>"Jean-Marc Laurent",'price'=>195000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/paysage2.jpg",'detailPage'=>"artwork-detail.html?id=2"],
                ['id'=>3,'title'=>"beau marche",'artist'=>"Amina Kamara",'price'=>425000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/paysage3.jpg",'detailPage'=>"artwork-detail.html?id=3"],
                ['id'=>4,'title'=>"Lumière du Soir",'artist'=>"Pierre Nkomo",'price'=>155000,'dimensions'=>"40 × 60 cm",'image'=>"assets/images/paysage4.jpg",'detailPage'=>"artwork-detail.html?id=4"],
                ['id'=>5,'title'=>"vue du quartier",'artist'=>"Claire Mbarga",'price'=>320000,'dimensions'=>"55 × 75 cm",'image'=>"assets/images/paysage5.jpg",'detailPage'=>"artwork-detail.html?id=5"],
                ['id'=>6,'title'=>"Douceur Matinale",'artist'=>"David Essono",'price'=>175000,'dimensions'=>"45 × 65 cm",'image'=>"assets/images/paysage16.jpg",'detailPage'=>"artwork-detail.html?id=6"],
                ['id'=>7,'title'=>"Plage Éternel",'artist'=>"Isabelle Fotso",'price'=>265000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/paysage18.jpg",'detailPage'=>"artwork-detail.html?id=7"],
                ['id'=>8,'title'=>"mont Cameroun",'artist'=>"Thomas Onana",'price'=>235000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/paysage4.jpg",'detailPage'=>"artwork-detail.html?id=8"],
                ['id'=>9,'title'=>"Col boreal",'artist'=>"Marie Ngono",'price'=>385000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/paysage2.jpg",'detailPage'=>"artwork-detail.html?id=9"],
                ['id'=>10,'title'=>"Jardin Secret",'artist'=>"Léa Tchoumba",'price'=>295000,'dimensions'=>"55 × 75 cm",'image'=>"assets/images/paysage2.jpg",'detailPage'=>"artwork-detail.html?id=10"],
                ['id'=>11,'title'=>"Expression Moderne",'artist'=>"Marc Atangana",'price'=>340000,'dimensions'=>"65 × 85 cm",'image'=>"assets/images/paysage2.jpg",'detailPage'=>"artwork-detail.html?id=11"],
                ['id'=>12,'title'=>"Fraîcheur de montagne",'artist'=>"Nadège Manga",'price'=>215000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/paysage2.jpg",'detailPage'=>"artwork-detail.html?id=12"],
                ['id'=>13,'title'=>"Fraîcheur Tropicale",'artist'=>"Nadège Manga",'price'=>215000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/paysage3.jpg",'detailPage'=>"artwork-detail.html?id=13"],
                ['id'=>14,'title'=>"lac Tropicale",'artist'=>"Nadège Manga",'price'=>215000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/paysage4.jpg",'detailPage'=>"artwork-detail.html?id=14"],
                ['id'=>15,'title'=>"Fraîcheur Tropicale",'artist'=>"Nadège Manga",'price'=>215000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/paysage5.jpg",'detailPage'=>"artwork-detail.html?id=15"],
                ['id'=>16,'title'=>"Harmonie du desert",'artist'=>"Paul Bekolo",'price'=>275000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/paysage16.jpg",'detailPage'=>"artwork-detail.html?id=16"],
                ['id'=>17,'title'=>"Le nil du Soir",'artist'=>"Pierre Nkomo",'price'=>155000,'dimensions'=>"40 × 60 cm",'image'=>"assets/images/paysage17.jpg",'detailPage'=>"artwork-detail.html?id=17"],
                ['id'=>18,'title'=>"Le pecheur du Soir",'artist'=>"Pierre Nkomo",'price'=>155000,'dimensions'=>"40 × 60 cm",'image'=>"assets/images/paysage18.jpg",'detailPage'=>"artwork-detail.html?id=18"],
                ['id'=>19,'title'=>"Le spinx",'artist'=>"Pierre Nkomo",'price'=>155000,'dimensions'=>"40 × 60 cm",'image'=>"assets/images/paysage0.jpg",'detailPage'=>"artwork-detail.html?id=19"],
            ];
            @endphp

            {{-- AFFICHAGE DES CARTES --}}
            @foreach($produitsPaysage as $p)
                <div class="artwork-card">

                    {{-- IMAGE --}}
                    <div class="artwork-image">
                        <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}">
                    </div>

                    {{-- INFOS --}}
                    <div class="artwork-info">
                        <h3 class="artist-name">{{ $p['title'] }}</h3>
                        <p class="artwork-title">{{ $p['artist'] }}</p>
                        <p class="artwork-details">{{ $p['dimensions'] }}</p>

                        <p class="price">{{ number_format($p['price'], 0, ',', ' ') }} FCFA</p>
                        
                    </div>

                </div>
            @endforeach

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="{{ asset('js/products.js') }}"></script>
@endsection
