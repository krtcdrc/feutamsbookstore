@extends('layouts.app')

@section('title', 'Home')

@section('nav-home-active', 'nav-link active')
{{-- UPDATED: Changed main-class to main-hero to apply the full background image in CSS --}}
@section('main-class', 'main-hero') 

@section('content')
    <div class="hero-card">
        
        {{-- REMOVED: The hero-card-background element is removed, as the image is now the main background. --}}
        {{-- <div class="hero-card-background">
            <img src="FEUimages/FEUBGG.png" alt="Home Card Background">
        </div> --}}
        
        <div class="hero-text">
            <h1>HORNS UP! TAMARAW</h1>
            <p>
                Discover our exclusive collection of school merchandise, from stylish apparel to
                essential supplies. Everything you need to represent your school with pride.
            </p>
            {{-- FIX: Updated the 'href' attribute to use the correct 'products' route name --}}
            <a href="{{ route('products') }}" class="btn-primary">SHOP NOW</a>
        </div>

        <div class="hero-image">
            <img src="FEUimages/feu modell.png"
                alt="FEU Shirt">
        </div>
    </div>
@endsection