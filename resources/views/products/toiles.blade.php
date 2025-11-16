@extends('layouts.app')

@section('title', 'Toiles')

@section('content')
<div class="main-container">

    {{-- TITRE --}}
    <h1 class="text-3xl font-bold mb-8 text-center">
        Toiles
    </h1>

    {{-- BARRE DE RECHERCHE --}}
    <div class="search-bar mb-6">
        <input type="text" class="search-input" placeholder="Rechercher une toile...">
    </div>

    {{-- GALERIE --}}
    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            {{-- PRODUITS STATIQUES TOILES --}}
            @php
            $toiles = [
                ['id'=>1,'title'=>"Toile en coton",'artist'=>"Arthur Boyle",'price'=>385000,'dimensions'=>"80 × 100 cm",'image'=>"assets/images/toile1.png",'detailPage'=>"artwork-detail.html?id=1"],
                ['id'=>2,'title'=>"Toile en coton",'artist'=>"Synthia Mah",'price'=>95000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/toile2.png",'detailPage'=>"artwork-detail.html?id=2"],
                ['id'=>3,'title'=>"Toile en coton",'artist'=>"Arnaud Owona",'price'=>125000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/toile3.png",'detailPage'=>"artwork-detail.html?id=3"],
                ['id'=>4,'title'=>"Toile en coton",'artist'=>"Mdr",'price'=>435000,'dimensions'=>"40 × 60 cm",'image'=>"assets/images/toile4.png",'detailPage'=>"artwork-detail.html?id=4"],
                ['id'=>5,'title'=>"Toile en coton",'artist'=>"Adamou Njoya",'price'=>300000,'dimensions'=>"55 × 75 cm",'image'=>"assets/images/toile5.png",'detailPage'=>"artwork-detail.html?id=5"],
                ['id'=>6,'title'=>"Toile en coton",'artist'=>"Cynthia Essono",'price'=>125000,'dimensions'=>"45 × 65 cm",'image'=>"assets/images/toile6.png",'detailPage'=>"artwork-detail.html?id=6"],
                ['id'=>7,'title'=>"Toile en coton",'artist'=>"Anabelle Ngono",'price'=>305000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/toile7.png",'detailPage'=>"artwork-detail.html?id=7"],
                ['id'=>8,'title'=>"Toile en coton",'artist'=>"Thomas Andre",'price'=>135000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/toile8.png",'detailPage'=>"artwork-detail.html?id=8"],
                ['id'=>9,'title'=>"Toile en coton",'artist'=>"Marie curie",'price'=>385000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/toile1.png",'detailPage'=>"artwork-detail.html?id=9"],
                ['id'=>10,'title'=>"Toile en coton",'artist'=>"Léa Kenfack",'price'=>295000,'dimensions'=>"55 × 75 cm",'image'=>"assets/images/toile2.png",'detailPage'=>"artwork-detail.html?id=10"],
                ['id'=>11,'title'=>"Toile en coton",'artist'=>"Cynthia Etoundi",'price'=>225000,'dimensions'=>"45 × 65 cm",'image'=>"assets/images/toile3.png",'detailPage'=>"artwork-detail.html?id=11"],
                ['id'=>12,'title'=>"Toile en coton",'artist'=>"Leon marchand",'price'=>305000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/toile4.png",'detailPage'=>"artwork-detail.html?id=12"],
            ];
            @endphp

            {{-- AFFICHAGE DES CARTES --}}
            @foreach($toiles as $t)
                <div class="artwork-card">

                    {{-- IMAGE --}}
                    <div class="artwork-image">
                        <img src="{{ asset($t['image']) }}" alt="{{ $t['title'] }}">
                    </div>

                    {{-- INFOS --}}
                    <div class="artwork-info">
                        <h3 class="artist-name">{{ $t['title'] }}</h3>
                        <p class="artwork-title">{{ $t['artist'] }}</p>
                        <p class="artwork-details">{{ $t['dimensions'] }}</p>

                        <p class="price">{{ number_format($t['price'], 0, ',', ' ') }} FCFA</p>
                       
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
