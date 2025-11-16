@extends('layouts.app')

@section('title', 'Peinture Pop Art')

@section('content')
<div class="main-container">

    {{-- TITRE --}}
    <h1 class="text-3xl font-bold mb-8 text-center">
        Peinture Pop Art
    </h1>

    {{-- BARRE DE RECHERCHE --}}
    <div class="search-bar mb-6">
        <input type="text" class="search-input" placeholder="Rechercher une peinture Pop Art...">
    </div>

    {{-- GALERIE --}}
    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            {{-- PRODUITS STATIQUES POP ART --}}
            @php
            $produitsPopArt = [
                ['id'=>1,'title'=>"Anette Tjaerby",'artist'=>"Arthur Boyle",'price'=>385000,'dimensions'=>"80 × 100 cm",'image'=>"assets/images/Anette Tjaerby.jpeg",'detailPage'=>"artwork-detail.html?id=1"],
                ['id'=>2,'title'=>"Believe your dreams",'artist'=>"Synthia Mah",'price'=>95000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/Img2.jpeg",'detailPage'=>"artwork-detail.html?id=2"],
                ['id'=>3,'title'=>"Multiface",'artist'=>"Arnaud Owona",'price'=>125000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/Img3.jpeg",'detailPage'=>"artwork-detail.html?id=3"],
                ['id'=>4,'title'=>"Marylin Monroe",'artist'=>"Mdr",'price'=>435000,'dimensions'=>"40 × 60 cm",'image'=>"assets/images/Img4.jpeg",'detailPage'=>"artwork-detail.html?id=4"],
                ['id'=>5,'title'=>"Scarface",'artist'=>"Adamou Njoya",'price'=>300000,'dimensions'=>"55 × 75 cm",'image'=>"assets/images/Img5.jpeg",'detailPage'=>"artwork-detail.html?id=5"],
                ['id'=>6,'title'=>"Femme noire",'artist'=>"Cynthia Essono",'price'=>125000,'dimensions'=>"45 × 65 cm",'image'=>"assets/images/Img6.jpeg",'detailPage'=>"artwork-detail.html?id=6"],
                ['id'=>7,'title'=>"Arc-en-ciel Éternel",'artist'=>"Anabelle Ngono",'price'=>305000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/arc-en-ciel eternel.jpeg",'detailPage'=>"artwork-detail.html?id=7"],
                ['id'=>8,'title'=>"The mourner",'artist'=>"Thomas Andre",'price'=>135000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/The cry.jpeg",'detailPage'=>"artwork-detail.html?id=8"],
                ['id'=>9,'title'=>"The romantic city",'artist'=>"Marie curie",'price'=>385000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/Paris by Lobo.jpeg",'detailPage'=>"artwork-detail.html?id=9"],
                ['id'=>10,'title'=>"Multiculturalisme",'artist'=>"Léa Kenfack",'price'=>295000,'dimensions'=>"55 × 75 cm",'image'=>"assets/images/Multicuturalisme.jpeg",'detailPage'=>"artwork-detail.html?id=10"],
                ['id'=>11,'title'=>"Culture pop",'artist'=>"Cynthia Etoundi",'price'=>225000,'dimensions'=>"45 × 65 cm",'image'=>"assets/images/Culture pop.jpeg",'detailPage'=>"artwork-detail.html?id=11"],
                ['id'=>12,'title'=>"Bizarrerie",'artist'=>"Leon marchand",'price'=>305000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/Bizarerrie.jpeg",'detailPage'=>"artwork-detail.html?id=12"],
            ];
            @endphp

            {{-- AFFICHAGE DES CARTES --}}
            @foreach($produitsPopArt as $p)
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
