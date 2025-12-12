@extends('layouts.app')

@section('title', 'Order Timeline')
@section('nav-all-orders-active', 'active') 
@section('main-class', 'main-order-status')

@section('content')

<div class="order-container">
    <div class="order-header-tabs">
        <a href="{{ route('order.status') }}" class="tab">All Orders</a>
        <a href="{{ route('unpaid') }}" class="tab">Unpaid</a>
        <a href="{{ route('completed') }}" class="tab">Completed</a>
        <a href="{{ route('my-shirts') }}" class="tab">My Shirts</a>
        <a href="{{ route('order.status.timeline') }}" class="tab active">Order Status</a>
        <a href="{{ route('reviews') }}" class="tab">Reviews</a>
        <a href="{{ route('cart') }}" class="tab">Cart</a>
    </div>

    {{-- Content section matching screenshot image_b12ba5.jpg --}}
    <div class="order-detail-card timeline-card">
        
        <div class="item-visual-col">
            <img src="{{ asset('FEUimages/feu mountation shirt.png') }}" alt="FEU Mountain Shirt" class="order-item-image">
        </div>
        
        <div class="item-info-col">
            <h4>FEU Mountain Shirt</h4>
            <p>Color: Green | Size: Large | Quantity: 1</p>
            <p class="order-id">Order #FECU2001002</p>
            <div class="input-group">
                <label>Mode of Payment:</label>
                <input type="text" value="Cash" readonly>
            </div>
        </div>

        <div class="timeline-col">
            <div class="timeline-item">
                <span class="timeline-dot unpaid-dot"></span>
                <p class="timeline-status">Unpaid</p>
                <p class="timeline-date">September 23, 2025 - 4:00 pm</p>
            </div>

            <div class="timeline-item">
                <span class="timeline-dot processing-dot"></span>
                <p class="timeline-status">Processing Order</p>
                <p class="timeline-date">September 24, 2025 - 11:00 am</p>
            </div>

            <div class="timeline-item active">
                <span class="timeline-dot pickup-dot"></span>
                <p class="timeline-status">Available to Pick-up</p>
                <p class="timeline-date">September 25, 2025 - 8:14 am</p>
            </div>
        </div>
        
        <div class="total-col">
            <p>Total:</p>
            <p class="total-price">₱450</p>
        </div>
    </div>
    
</div>

@endsection