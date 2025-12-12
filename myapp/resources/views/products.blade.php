@extends('layouts.app')

@section('title', 'Products')

{{-- Set the active link for the navigation bar (Assuming your layout uses this) --}}
@section('nav-products-active', 'nav-link active')

{{-- Use a specific class for the main content area --}}
@section('main-class', 'main-products')

@section('content')
    <div class="products-container">
        <div class="background-overlay">
            {{-- Image of FEU Cavite building as background overlay --}}
        </div>
        <div class="products-content-card">
            <div class="filters-sort-wrap">
                
                {{-- Filter Dropdown --}}
                <div class="filter-group">
                    <label for="filter-by">FILTER BY</label>
                    <div class="dropdown">
                        <button class="dropdown-toggle" id="filter-by">
                            {{-- Dynamically set button text based on 'filter' parameter. Default is 'All Products'. --}}
                            {{ 
                                match (request('filter')) {
                                    'spirit' => 'FEU Spirit Shirts',
                                    'lace' => 'FEU ID Lace',
                                    default => 'All Products', // Default text if no or unknown filter is applied
                                } 
                            }} ▾
                        </button>
                        
                        <div class="dropdown-menu"> 
                            {{-- All Products Link (Default State) --}}
                            <a href="{{ route('products', request()->except('filter')) }}" 
                            class="dropdown-item {{ !request('filter') || request('filter') == 'all' ? 'active' : '' }}">All Products</a>

                            {{-- FEU Spirit Shirts Link --}}
                            <a href="{{ route('products', array_merge(request()->except('filter'), ['filter' => 'spirit'])) }}" 
                            class="dropdown-item {{ request('filter') == 'spirit' ? 'active' : '' }}">FEU Spirit Shirts</a>

                            {{-- FEU ID Lace Link --}}
                            <a href="{{ route('products', array_merge(request()->except('filter'), ['filter' => 'lace'])) }}" 
                            class="dropdown-item {{ request('filter') == 'lace' ? 'active' : '' }}">FEU ID Lace</a>
                        </div>
                    </div>
                </div>

                {{-- Sort Dropdown --}}
                <div class="filter-group">
                    <label for="sort-by">SORT BY</label>
                    <div class="dropdown">
                        <button class="dropdown-toggle" id="sort-by">
                            {{-- Dynamically set button text based on 'sort' parameter. Default is 'Best Selling'. --}}
                            {{ 
                                match (request('sort')) {
                                    'featured' => 'Featured',
                                    'price_asc' => 'Price, low to high',
                                    'price_desc' => 'Price, high to low',
                                    default => 'Best Selling', // Default text if no or unknown sort is applied
                                }
                            }} ▾
                        </button>
                        
                        <div class="dropdown-menu">
                            {{-- Featured Link --}}
                            <a href="{{ route('products', array_merge(request()->except('sort'), ['sort' => 'featured'])) }}" 
                            class="dropdown-item {{ request('sort') == 'featured' ? 'active' : '' }}">Featured</a>

                            {{-- Best Selling Link (Default State) --}}
                            <a href="{{ route('products', array_merge(request()->except('sort'), ['sort' => 'best'])) }}" 
                            class="dropdown-item {{ request('sort', 'best') == 'best' ? 'active' : '' }}">Best Selling</a>

                            {{-- Price, low to high Link --}}
                            <a href="{{ route('products', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}" 
                            class="dropdown-item {{ request('sort') == 'price_asc' ? 'active' : '' }}">Price, low to high</a>

                            {{-- Price, high to low Link --}}
                            <a href="{{ route('products', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}" 
                            class="dropdown-item {{ request('sort') == 'price_desc' ? 'active' : '' }}">Price, high to low</a>
                        </div>
                    </div>
                </div>
            </div>

            {{----------------------------------------------------------------------}}
            {{-- CONDITIONAL PRODUCT GRIDS --}}
            {{----------------------------------------------------------------------}}
            
            <div class="product-grid">

                {{-- 1. SPIRIT SHIRTS (Always show unless filtered ONLY by lace) --}}
                @if(!request('filter') || request('filter') == 'all' || request('filter') == 'spirit')
                    {{-- Spirit Shirt Product Cards --}}
                    <a href="{{ route('product.show', ['id' => 1]) }}" class="product-card">
                        <div class="product-image">
                            <img src="FEUimages/feu mountation shirt.png"
                                alt="FEU Mountain Shirt">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU Mountain Shirt</p>
                            <p class="product-price">₱450.00</p>
                        </div>
                    </a>

                    <a href="{{ route('product.show', ['id' => 2]) }}" class="product-card">
                        <div class="product-image">
                            <img src="FEUimages/feu nrh shirt.png"
                                alt="FEU NRH Shirt">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU NRH Shirt</p>
                            <p class="product-price">₱460.00</p>
                        </div>
                    </a>

                    <a href="{{ route('product.show', ['id' => 3]) }}" class="product-card">
                        <div class="product-image">
                            <img src="FEUimages/feu lettertype vinyl shirt.png"
                                alt="FEU LetterType Vinyl Shirt">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU LetterType Vinyl Shirt</p>
                            <p class="product-price">₱460.00</p>
                        </div>
                    </a>

                    <a href="{{ route('product.show', ['id' => 4]) }}" class="product-card">
                        <div class="product-image">
                            <img src="FEUimages/feu all shades shirt.png"
                                alt="Tamaraws All Shades Shirt">
                        </div>
                        <div class="product-info">
                            <p class="product-name">Tamaraws All Shades Shirt</p>
                            <p class="product-price">₱460.00</p>
                        </div>
                    </a>
                @endif
                
                {{-- 2. ID LACES (Always show unless filtered ONLY by spirit) --}}
                @if(!request('filter') || request('filter') == 'all' || request('filter') == 'lace')
                    {{-- ID Lace Product Cards (using the provided FEUimages paths) --}}
                    <a href="{{ route('product.show', ['id' => 'lace-1']) }}" class="product-card">
                        <div class="product-image">
                            {{-- Preserving user's image source --}}
                            <img src="FEUimages/feu university id lace.png" alt="FEU University I.D lace">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU University I.D lace</p>
                            <p class="product-price">₱120.00</p>
                        </div>
                    </a>
                    <a href="{{ route('product.show', ['id' => 'lace-2']) }}" class="product-card">
                        <div class="product-image">
                            {{-- Preserving user's image source --}}
                            <img src="FEUimages/feu galaxy lanyard.png" alt="FEU Galaxy Lanyard">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU Galaxy Lanyard</p>
                            <p class="product-price">₱120.00</p>
                        </div>
                    </a>
                    <a href="{{ route('product.show', ['id' => 'lace-3']) }}" class="product-card">
                        <div class="product-image">
                            {{-- Preserving user's image source --}}
                            <img src="FEUimages/feu go fight.png" alt="FEU University I.D lace">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU University I.D lace</p>
                            <p class="product-price">₱100.00</p>
                        </div>
                    </a>
                    <a href="{{ route('product.show', ['id' => 'lace-4']) }}" class="product-card">
                        <div class="product-image">
                            {{-- Preserving user's image source --}}
                            <img src="FEUimages/feu black lanyard.png" alt="FEU University I.D lace">
                        </div>
                        <div class="product-info">
                            <p class="product-name">FEU University I.D lace</p>
                            <p class="product-price">₱120.00</p>
                        </div>
                    </a>
                @endif
            </div>

            <div class="pagination-note-wrap">
                <div class="note-box">
                    <span class="note-title">NOTE:</span>
                    <p class="note-text">Site Pick Up - You may pick up the item(s) at the FEU Cavite Bookstore. Strictly no delivery. <br> Payment - Strictly over the counter.</p>
                </div>
                <div class="pagination-controls">
                    {{-- Check if filter is 'lace' to simulate being on Page 2 (Matching the image) --}}
                    @if(request('filter') == 'lace')
                        <button class="nav-arrow">
                            &larr;
                        </button>
                        <button class="nav-arrow">
                            Page 2 of 3 &rarr;
                        </button>
                    @else
                        {{-- Default or other filters state (Page 1) --}}
                        <button class="nav-arrow disabled">
                            &larr; Page 1 of 3
                        </button>
                        <button class="nav-arrow">
                            &rarr;
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection