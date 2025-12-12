@extends('layouts.app')

@section('title', 'Completed Orders')
@section('nav-all-orders-active', 'active') 
@section('main-class', 'main-order-status')

@section('content')

<div class="order-container">
    <div class="order-header-tabs">
        <a href="{{ route('order.status') }}" class="tab">All Orders</a>
        <a href="{{ route('unpaid') }}" class="tab">Unpaid</a>
        <a href="{{ route('completed') }}" class="tab active">Completed</a>
        <a href="{{ route('my-shirts') }}" class="tab">My Shirts</a>
        <a href="{{ route('order.status.timeline') }}" class="tab">Order Status</a>
        <a href="{{ route('reviews') }}" class="tab">Reviews</a>
        <a href="{{ route('cart') }}" class="tab">Cart</a>
    </div>

    {{-- Content section matching screenshot image_b11197.jpg --}}
    <div class="order-detail-card completed-card">
        <h3><span class="status-indicator completed-dot"></span> Completed / Received</h3>
        <p class="order-id">Order #FECU2001002</p>

        <div class="item-details-row">
            <div class="item-visual-col">
                <img src="{{ asset('FEUimages/feu mountation shirt.png') }}" alt="FEU Mountain Shirt" class="order-item-image">
            </div>
            
            <div class="item-info-col">
                <h4>FEU Mountain Shirt</h4>
                <p>Color: Green | Size: Large | Quantity: 1</p>
                <div class="input-group">
                    <label>Mode of Payment:</label>
                    <input type="text" value="Cash" readonly>
                </div>
            </div>

            <div class="review-form-col">
                <div class="rating-row">
                    <label>Rate:</label>
                    <span class="stars">★★☆☆☆</span> 
                </div>
                
                <div class="review-media-upload">
                    <div class="media-option">
                        <label for="photo-upload">📷 Photo</label>
                        <input type="file" id="photo-upload" style="display:none;">
                    </div>
                    <div class="media-option">
                        <label for="video-upload">📹 Video</label>
                        <input type="file" id="video-upload" style="display:none;">
                    </div>
                </div>

                <div class="review-text-area">
                    <textarea placeholder="Write 100 Characters"></textarea>
                    <div class="review-ratings-detail">
                        <p>Service: <span class="stars">★★★★☆</span></p>
                        <p>Process Speed: <span class="stars">★★★★☆</span></p>
                    </div>
                </div>

                <div class="review-submit-row">
                    <label class="anon-checkbox"><input type="checkbox"> Review Anonymously</label>
                    <button class="btn-primary submit-review">SUBMIT</button>
                </div>
            </div>

            <div class="total-col">
                <p>Total:</p>
                <p class="total-price">₱450</p>
            </div>
        </div>

    </div>

</div>

@endsection