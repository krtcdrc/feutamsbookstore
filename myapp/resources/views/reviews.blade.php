@extends('layouts.app')

@section('title', 'My Reviews')
@section('nav-all-orders-active', 'active') 
@section('main-class', 'main-order-status')

@section('content')

<div class="order-container">
    <div class="order-header-tabs">
        <a href="{{ route('order.status') }}" class="tab">All Orders</a>
        <a href="{{ route('unpaid') }}" class="tab">Unpaid</a>
        <a href="{{ route('completed') }}" class="tab">Completed</a>
        <a href="{{ route('my-shirts') }}" class="tab">My Shirts</a>
        <a href="{{ route('order.status.timeline') }}" class="tab">Order Status</a>
        <a href="{{ route('reviews') }}" class="tab active">Reviews</a>
        <a href="{{ route('cart') }}" class="tab">Cart</a>
    </div>

    {{-- Content section matching screenshot image_b11102.jpg --}}
    <div class="reviews-list">
        
        {{-- Review Card 1 --}}
        <div class="review-card">
            <div class="review-item-visual">
                <img src="{{ asset('FEUimages/feu all shades shirt.png') }}" alt="Shirt" class="review-item-image">
            </div>
            
            <div class="review-details-col">
                <h4>FEU All Shades Shirt</h4>
                <p>Color: Green | Size: Large | Quantity: 1 | Total: ₱450</p>
                <p class="review-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>

            <div class="review-ratings-col">
                <p>Service: <span class="stars">★★★★☆</span></p>
                <p>Quality: <span class="stars">★★★★☆</span></p>
                <p>Process Speed: <span class="stars">★★★★☆</span></p>
                <p>Overall Satisfaction: <span class="stars">★★★★☆</span></p>
                <p class="anon-text">☑ Reviewed Anonymously</p>
            </div>

            <div class="review-media-col">
                <div class="media-placeholder">
                    <p>View Uploaded Media</p>
                </div>
            </div>
        </div>

        {{-- Review Card 2 --}}
        <div class="review-card">
            <div class="review-item-visual">
                <img src="{{ asset('FEUimages/feu mountation shirt.png') }}" alt="Shirt" class="review-item-image">
            </div>
            
            <div class="review-details-col">
                <h4>FEU Mountain Shirt</h4>
                <p>Color: Yellow | Size: Small | Quantity: 2 | Total: ₱900</p>
                <p class="review-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>

            <div class="review-ratings-col">
                <p>Service: <span class="stars">★★★★☆</span></p>
                <p>Quality: <span class="stars">★★★★☆</span></p>
                <p>Process Speed: <span class="stars">★★☆☆☆</span></p>
                <p>Overall Satisfaction: <span class="stars">★★★☆☆</span></p>
                <p class="anon-text">☑ Reviewed Anonymously</p>
            </div>

            <div class="review-media-col">
                <div class="media-placeholder">
                    <p>View Uploaded Media</p>
                </div>
            </div>
        </div>

    </div>
    
</div>

@endsection