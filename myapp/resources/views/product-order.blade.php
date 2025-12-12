@extends('layouts.app')

@section('title', $product['name'])
@section('nav-products-active', 'nav-link active')
@section('main-class', 'main-product-order')

@section('content')
<div class="product-order-container">
    <div class="product-order-card">

        {{-- LEFT: Product Image --}}
        <div class="product-order-image">
            <div class="product-frame">
                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}">
            </div>
        </div>

        {{-- RIGHT: Product Info + Form --}}
        <div class="product-order-details">
            <h2 class="product-title">{{ $product['name'] }}</h2>
            <p class="product-price">₱{{ number_format($product['price'], 2) }}</p>
            <p class="product-stock">Stock: {{ $product['stock'] }}</p>

            <form class="product-order-form">
                <div class="order-form-row">
                    {{-- SIZE --}}
                    <div class="order-field">
                        <label for="size">Size</label>
                        <select id="size" name="size" class="order-select" required>
                            <option value="" selected disabled>Select size</option>
                            <option value="XS">XS</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="2XL">2XL</option>
                        </select>
                    </div>

                    {{-- COLOR --}}
                    <div class="order-field">
                        <label for="color">Color</label>
                        <select id="color" name="color" class="order-select" required>
                            <option value="" selected disabled>Select color</option>
                            <option value="green">Green</option>
                            <option value="gold">Gold</option>
                            <option value="white">White</option>
                            <option value="black">Black</option>
                        </select>
                    </div>

                    {{-- QUANTITY --}}
                    <div class="order-field">
                        <label for="quantity">Quantity</label>
                        <select id="quantity" name="quantity" class="order-select" required>
                            <option value="" selected disabled>Select qty</option>
                            @for ($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="order-buttons">
                    <button type="button" class="btn-reserve">RESERVE NOW</button>
                    <button type="button" class="btn-add-cart">ADD TO CART</button>
                </div>

                <p class="order-note">
                    Have an account? Click to auto-fill your order details later.
                </p>
            </form>

        </div>
    </div>
</div>
@endsection
