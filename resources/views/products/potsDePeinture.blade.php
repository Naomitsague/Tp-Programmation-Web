@extends('layouts.app')

@section('title', 'Pots de Peinture')

@section('content')
<div class="main-container">

    <h1 class="text-3xl font-bold mb-8 text-center">
        Pots de Peinture
    </h1>

    <div class="search-bar mb-6">
        <input type="text" class="search-input" placeholder="Rechercher un pot de peinture...">
    </div>

    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            @php
            $pots = [
                ['id'=>1,'title'=>"Argent Métallisée",'type'=>"pot",'price'=>12500,'image'=>"assets/images/pots/argent.jpg",'color'=>"argent",'bestseller'=>true],
                ['id'=>2,'title'=>"Beige Naturel",'type'=>"pot",'price'=>8500,'image'=>"assets/images/pots/beige.jpg",'color'=>"beige",'bestseller'=>false],
                ['id'=>3,'title'=>"Blanc Pur",'type'=>"pot",'price'=>7500,'image'=>"assets/images/pots/blanc.jpg",'color'=>"blanc",'bestseller'=>false],
                ['id'=>4,'title'=>"Bleu Royal",'type'=>"pot",'price'=>9500,'image'=>"assets/images/pots/bleu.jpg",'color'=>"bleu",'bestseller'=>false],
                ['id'=>5,'title'=>"Cyan Éclatant",'type'=>"pot",'price'=>10500,'image'=>"assets/images/pots/cyan.jpg",'color'=>"cyan",'bestseller'=>true],
                ['id'=>6,'title'=>"Gris Moderne",'type'=>"pot",'price'=>8000,'image'=>"assets/images/pots/gris.jpg",'color'=>"gris",'bestseller'=>false],
                ['id'=>7,'title'=>"Jaune Soleil",'type'=>"pot",'price'=>9000,'image'=>"assets/images/pots/jaune.jpg",'color'=>"jaune",'bestseller'=>false],
                ['id'=>8,'title'=>"Magenta Vibrant",'type'=>"pot",'price'=>11500,'image'=>"assets/images/pots/magenta.jpg",'color'=>"magenta",'bestseller'=>true],
                ['id'=>9,'title'=>"Marron Terre",'type'=>"pot",'price'=>8500,'image'=>"assets/images/pots/marron.jpg",'color'=>"marron",'bestseller'=>false],
                ['id'=>10,'title'=>"Noir Intense",'type'=>"pot",'price'=>7500,'image'=>"assets/images/pots/noir.jpg",'color'=>"noir",'bestseller'=>false],
                ['id'=>11,'title'=>"Orange Énergique",'type'=>"pot",'price'=>9500,'image'=>"assets/images/pots/orange.jpg",'color'=>"orange",'bestseller'=>false],
                ['id'=>12,'title'=>"Rose Tendre",'type'=>"pot",'price'=>9000,'image'=>"assets/images/pots/rose.jpg",'color'=>"rose",'bestseller'=>false],
                ['id'=>13,'title'=>"Rouge Passion",'type'=>"pot",'price'=>10000,'image'=>"assets/images/pots/rouge.jpg",'color'=>"rouge",'bestseller'=>false],
                ['id'=>14,'title'=>"Turquoise Océan",'type'=>"pot",'price'=>11000,'image'=>"assets/images/pots/turquoise.jpg",'color'=>"turquoise",'bestseller'=>true],
                ['id'=>15,'title'=>"Vert Nature",'type'=>"pot",'price'=>9500,'image'=>"assets/images/pots/vert.jpg",'color'=>"vert",'bestseller'=>false],
                ['id'=>16,'title'=>"Violet Mystique",'type'=>"pot",'price'=>10500,'image'=>"assets/images/pots/violet.jpg",'color'=>"violet",'bestseller'=>false]
            ];
            @endphp

            @foreach($pots as $p)
                <div class="artwork-card">
                    <div class="artwork-image">
                        <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}">
                    </div>
                    <div class="artwork-info">
                        <h3 class="artist-name">{{ $p['title'] }}</h3>
                        <p class="artwork-details">Couleur : {{ $p['color'] }}</p>
                        <p class="price">{{ number_format($p['price'], 0, ',', ' ') }} FCFA</p>
                        @if($p['bestseller'])
                        @endif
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
