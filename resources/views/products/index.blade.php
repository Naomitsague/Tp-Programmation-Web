@extends('layouts.app')

@section('title', $categorie ? $categorie->nom : 'Toutes les œuvres')

@section('content')
<div class="main-container">

    {{-- TITRE --}}
    <h1 class="text-3xl font-bold mb-8 text-center">
        {{ $categorie ? 'Dessins : ' . $categorie->nom : 'Toutes les Œuvres' }}
    </h1>

    {{-- BARRE DE RECHERCHE --}}
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Rechercher un produit...">
    </div>

    {{-- GALERIE --}}
    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            {{-- MODE DYNAMIQUE (cas 2) --}}
            @if (!$static)

                @foreach ($produits as $p)
                    <div class="artwork-card">

                        {{-- IMAGE DU PRODUIT --}}
                        <div class="artwork-image">
                            <img src="{{ asset($p->images->first()->url_image ?? 'assets/images/default.jpg') }}" 
                                 alt="{{ $p->nom }}">
                        </div>

                        {{-- INFOS DU PRODUIT --}}
                        <div class="artwork-info">
                            
                            <h3 class="artist-name">{{ $p->nom }}</h3>

                            @if ($p->categorie)
                                <p class="artwork-title">
                                    {{ $p->categorie->nom }}
                                </p>
                            @endif

                            <p class="artwork-details">
                                {{ Str::limit($p->description, 75) }}
                            </p>

                            <p class="price">
                                {{ number_format($p->prix, 0, ',', ' ') }} FCFA
                            </p>
                        </div>

                    </div>
                @endforeach

            @endif

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="{{ asset('js/products.js') }}"></script>
@endsection
