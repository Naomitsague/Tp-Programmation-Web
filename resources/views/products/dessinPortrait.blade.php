@extends('layouts.app')

@section('title', 'Dessin de Portrait')

@section('content')
<div class="main-container">

    <h1 class="text-3xl font-bold mb-8 text-center">
        Dessin de Portrait
    </h1>

    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">
            @php
            $portraits = [
                ['id'=>1,'title'=>"Portrait enfant",'artist'=>"John Matos Crash",'price'=>20000,'dimensions'=>"30 × 40 cm",'image'=>"assets/images/dessin_portrait/enfant_01.jpeg",'size'=>"petit",'technique'=>"couleur",'colors'=>["marron","beige"],'bestseller'=>true],
                ['id'=>2,'title'=>"Enfant nature",'artist'=>"Barbara Kroll",'price'=>4000,'dimensions'=>"64 × 49 cm",'image'=>"assets/images/dessin_portrait/femme_01.jpeg",'size'=>"grand",'technique'=>"couleur",'colors'=>["marron","beige","vert"]],
                ['id'=>3,'title'=>"Œil",'artist'=>"Reinaldo Chavez",'price'=>12500,'dimensions'=>"16 × 11 cm",'image'=>"assets/images/dessin_portrait/femme1_oeil.jpeg",'size'=>"petit",'technique'=>"realiste",'colors'=>["noir","blanc","gris"]],

                ['id'=>22,'title'=>"Figure africaine",'artist'=>"Sophie Martin",'price'=>9000,'dimensions'=>"42 × 30 cm",'image'=>"assets/images/dessin_portrait/femme_04.jpeg",'size'=>"moyen",'technique'=>"couleur",'colors'=>["orange","marron","beige"]],
            ];
            @endphp

            @foreach($portraits as $p)
                <div class="artwork-card">
                    <div class="artwork-image">
                        <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}">
                    </div>
                    <div class="artwork-info">
                        <h3 class="artist-name">{{ $p['title'] }}</h3>
                        <p class="artist-name">Artiste : {{ $p['artist'] }}</p>
                        <p class="artwork-details">Dimensions : {{ $p['dimensions'] }}</p>
                        <p class="artwork-details">Technique : {{ $p['technique'] }}</p>
                        <p class="price">{{ number_format($p['price'],0,',',' ') }} FCFA</p>
                        @if(!empty($p['bestseller']) && $p['bestseller'])
                           
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    </div>

</div>
@endsection
