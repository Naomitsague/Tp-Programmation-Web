@extends('layouts.app')

@section('title', 'Dessin de Rue')

@section('content')
<div class="main-container">

    <h1 class="text-3xl font-bold mb-8 text-center">
        Dessin de Rue
    </h1>

    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">
            @php
            $rues = [
                ['id'=>1,'title'=>"Matin sur Douala",'artist'=>"Joseph Etoundi",'price'=>245000,'dimensions'=>"60 × 80 cm",'image'=>"assets/images/rue1.png",'technique'=>"estampe"],
                ['id'=>2,'title'=>"Rue des Artisans",'artist'=>"Clarisse Ndongo",'price'=>185000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/rue2.png",'technique'=>"sérigraphie"],
                ['id'=>3,'title'=>"Marché Central",'artist'=>"Amina Kamara",'price'=>395000,'dimensions'=>"70 × 90 cm",'image'=>"assets/images/rue3.png",'technique'=>"lithographie",'bestseller'=>true,'nouveau'=>true],
                // ... Ajouter tous les autres ...
                ['id'=>13,'title'=>"Ambiance du Quartier",'artist'=>"Paul Bekolo",'price'=>255000,'dimensions'=>"50 × 70 cm",'image'=>"assets/images/rue13.png",'technique'=>"estampe"],
            ];
            @endphp

            @foreach($rues as $r)
                <div class="artwork-card">
                    <div class="artwork-image">
                        <img src="{{ asset($r['image']) }}" alt="{{ $r['title'] }}">
                    </div>
                    <div class="artwork-info">
                        <h3 class="artist-name">{{ $r['title'] }}</h3>
                        <p class="artist-name">Artiste : {{ $r['artist'] }}</p>
                        <p class="artwork-details">Dimensions : {{ $r['dimensions'] }}</p>
                        <p class="artwork-details">Technique : {{ $r['technique'] }}</p>
                        <p class="price">{{ number_format($r['price'],0,',',' ') }} FCFA</p>
                        @if(!empty($r['bestseller']) && $r['bestseller'])
                            <p class="bestseller">Meilleure Vente</p>
                        @endif
                        @if(!empty($r['nouveau']) && $r['nouveau'])
                            <p class="nouveau">Nouveau</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
