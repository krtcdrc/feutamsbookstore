@extends('layouts.app')

@section('title', 'Unpaid Orders')
@section('nav-all-orders-active', 'active') 
@section('main-class', 'main-order-status')

@section('content')

<div class="order-container">
    <div class="order-header-tabs">
        <a href="{{ route('order.status') }}" class="tab">All Orders</a>
        <a href="{{ route('unpaid') }}" class="tab active">Unpaid</a>
        <a href="{{ route('completed') }}" class="tab">Completed</a>
        <a href="{{ route('my-shirts') }}" class="tab">My Shirts</a>
        <a href="{{ route('order.status.timeline') }}" class="tab">Order Status</a>
        <a href="{{ route('reviews') }}" class="tab">Reviews</a>
        <a href="{{ route('cart') }}" class="tab">Cart</a>
    </div>

    {{-- Content section matching screenshot image_b197cb.jpg --}}
    <div class="order-detail-card unpaid-card">
        <h3><span class="status-indicator unpaid-dot"></span> Unpaid/To-be-claim</h3>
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
            
            <div class="pickup-info-col">
                <p class="pickup-title">📍 Pick up Information</p>
                <ul>
                    <li>Pick-up Location: Tambook Bookstore (Fixed)</li>
                    <li>Payment Method: Cash (Over-the-Counter, on Pick-Up)</li>
                </ul>
                <div class="note-box">
                    <strong>NOTE:</strong> Site Pick Up - You may pick-up the item(s) at the FEU Cavite Bookstore. Strictly no delivery. Payment: Strictly over the counter.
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