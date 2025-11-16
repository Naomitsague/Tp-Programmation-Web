@extends('layouts.app')

@section('title', 'Dessin à Eau')

@section('content')
<div class="main-container">

    <h1 class="text-3xl font-bold mb-8 text-center">
        Dessin à Eau
    </h1>

    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">
            @php
            $dessinEau = [
                ['id'=>1,'title'=>"Esquisse Moderne",'description'=>"Dessin au fusain de Stanley Kustamin.",'price'=>15000,'image'=>"assets/images/stanley-kustamin-OKR8bAiU_sY-unsplash.jpg"],
                ['id'=>2,'title'=>"Abstraction Bleue",'description'=>"Oeuvre numérique de Susan Wilkinson.",'price'=>22000,'image'=>"assets/images/susan-wilkinson-HwRiIX60p9M-unsplash.jpg"],
                // ... Ajouter tous les autres ...
                ['id'=>15,'title'=>"Gravure Bleue",'description'=>"Illustration encre de la NY Public Library.",'price'=>14500,'image'=>"assets/images/the-new-york-public-library-zPxCdKcj-PQ-unsplash.jpg"],
            ];
            @endphp

            @foreach($dessinEau as $d)
                <div class="artwork-card">
                    <div class="artwork-image">
                        <img src="{{ asset($d['image']) }}" alt="{{ $d['title'] }}">
                    </div>
                    <div class="artwork-info">
                        <h3 class="artist-name">{{ $d['title'] }}</h3>
                        <p class="artwork-details">{{ $d['description'] }}</p>
                        <p class="price">{{ number_format($d['price'],0,',',' ') }} FCFA</p>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

</div>
@endsection
