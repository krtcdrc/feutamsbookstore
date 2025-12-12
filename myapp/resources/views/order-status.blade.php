@extends('layouts.app')

@section('title', 'All Orders')
@section('nav-all-orders-active', 'active') 
@section('main-class', 'main-order-status')

@section('content')

<div class="order-container">
    <div class="order-header-tabs">
        <a href="{{ route('order.status') }}" class="tab active">All Orders</a>
        <a href="{{ route('unpaid') }}" class="tab">Unpaid</a>
        <a href="{{ route('completed') }}" class="tab">Completed</a>
        <a href="{{ route('my-shirts') }}" class="tab">My Shirts</a>
        <a href="{{ route('order.status.timeline') }}" class="tab">Order Status</a>
        <a href="{{ route('reviews') }}" class="tab">Reviews</a>
        <a href="{{ route('cart') }}" class="tab">Cart</a>
    </div>

    {{-- Content for the All Orders list goes here --}}

</div>

@endsection