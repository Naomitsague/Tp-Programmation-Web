@extends('layouts.app')

@section('title', 'Art Abstrait')

@section('content')
<div class="main-container">

    {{-- TITRE --}}
    <h1 class="text-3xl font-bold mb-8 text-center">
        Art Abstrait
    </h1>

    {{-- BARRE DE RECHERCHE --}}
    <div class="search-bar mb-6">
        <input type="text" class="search-input" placeholder="Rechercher une œuvre abstraite...">
    </div>

    {{-- GALERIE --}}
    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            {{-- 🎨 PRODUITS STATIQUES ART ABSTRAIT --}}
            @php
            $produitsAbstraits = [
                [
                    'id' => 1,
                    'title' => "Rêves Abstraits",
                    'artist' => "Sophie Dubois",
                    'price' => 285000,
                    'dimensions' => "60 × 80 cm",
                    'image' => "assets/images/IMG_3433.JPG",
                    'detailPage' => "artwork-detail.html?id=1"
                ],
                [
                    'id' => 2,
                    'title' => "Horizon Urbain",
                    'artist' => "Jean-Marc Laurent",
                    'price' => 195000,
                    'dimensions' => "50 × 70 cm",
                    'image' => "assets/images/IMG_3434.JPG",
                    'detailPage' => "artwork-detail.html?id=2"
                ],
                [
                    'id' => 3,
                    'title' => "Océan Intérieur",
                    'artist' => "Amina Kamara",
                    'price' => 425000,
                    'dimensions' => "70 × 90 cm",
                    'image' => "assets/images/IMG_3435.JPG",
                    'detailPage' => "artwork-detail.html?id=3"
                ],
                [
                    'id' => 4,
                    'title' => "Lumière du Soir",
                    'artist' => "Pierre Nkomo",
                    'price' => 155000,
                    'dimensions' => "40 × 60 cm",
                    'image' => "assets/images/IMG_3436.JPG",
                    'detailPage' => "artwork-detail.html?id=4"
                ],
                [
                    'id' => 5,
                    'title' => "Nuit Étoilée",
                    'artist' => "Claire Mbarga",
                    'price' => 320000,
                    'dimensions' => "55 × 75 cm",
                    'image' => "assets/images/IMG_3437.JPG",
                    'detailPage' => "artwork-detail.html?id=5"
                ],
                [
                    'id' => 6,
                    'title' => "Douceur Matinale",
                    'artist' => "David Essono",
                    'price' => 175000,
                    'dimensions' => "45 × 65 cm",
                    'image' => "assets/images/IMG_3438.JPG",
                    'detailPage' => "artwork-detail.html?id=6"
                ],
                [
                    'id' => 7,
                    'title' => "Printemps Éternel",
                    'artist' => "Isabelle Fotso",
                    'price' => 265000,
                    'dimensions' => "60 × 80 cm",
                    'image' => "assets/images/IMG_3439.JPG",
                    'detailPage' => "artwork-detail.html?id=7"
                ],
                [
                    'id' => 8,
                    'title' => "Chaleur d'Automne",
                    'artist' => "Thomas Onana",
                    'price' => 235000,
                    'dimensions' => "50 × 70 cm",
                    'image' => "assets/images/IMG_3440.JPG",
                    'detailPage' => "artwork-detail.html?id=8"
                ],
                [
                    'id' => 9,
                    'title' => "Ciel Serein",
                    'artist' => "Marie Ngono",
                    'price' => 385000,
                    'dimensions' => "70 × 90 cm",
                    'image' => "assets/images/IMG_3441.JPG",
                    'detailPage' => "artwork-detail.html?id=9"
                ],
                [
                    'id' => 10,
                    'title' => "Jardin Secret",
                    'artist' => "Léa Tchoumba",
                    'price' => 295000,
                    'dimensions' => "55 × 75 cm",
                    'image' => "assets/images/IMG_3442.JPG",
                    'detailPage' => "artwork-detail.html?id=10"
                ],
                [
                    'id' => 11,
                    'title' => "Expression Moderne",
                    'artist' => "Marc Atangana",
                    'price' => 340000,
                    'dimensions' => "65 × 85 cm",
                    'image' => "assets/images/IMG_3443.JPG",
                    'detailPage' => "artwork-detail.html?id=11"
                ],
                [
                    'id' => 12,
                    'title' => "Fraîcheur Tropicale",
                    'artist' => "Nadège Manga",
                    'price' => 215000,
                    'dimensions' => "50 × 70 cm",
                    'image' => "assets/images/IMG_3444.JPG",
                    'detailPage' => "artwork-detail.html?id=12"
                ],
                [
                    'id' => 13,
                    'title' => "Harmonie Colorée",
                    'artist' => "Paul Bekolo",
                    'price' => 275000,
                    'dimensions' => "60 × 80 cm",
                    'image' => "assets/images/IMG_3445.JPG",
                    'detailPage' => "artwork-detail.html?id=13"
                ],
            ];
            @endphp

            {{-- AFFICHAGE DES CARTES --}}
            @foreach($produitsAbstraits as $p)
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
