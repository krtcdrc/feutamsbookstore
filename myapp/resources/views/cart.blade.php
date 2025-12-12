@extends('layouts.app')

@section('title', 'Shopping Cart')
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
        <a href="{{ route('reviews') }}" class="tab">Reviews</a>
        <a href="{{ route('cart') }}" class="tab active">Cart</a>
    </div>

    {{-- Cart content goes here --}}
    <div style="text-align: center; padding: 50px; font-size: 1.2em;">
        <h2>🛒 Your Shopping Cart is Empty</h2>
        <p>Start adding products from the <a href="{{ route('products') }}">Products page</a>.</p>
    </div>
</div>

@endsection