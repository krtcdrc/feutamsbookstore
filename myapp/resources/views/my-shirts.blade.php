@extends('layouts.app')

@section('title', 'My Shirts')
@section('nav-all-orders-active', 'active')
@section('main-class', 'main-my-shirts-page')

@section('content')

<div class="order-container">
    <div class="order-header-tabs">
        <a href="{{ route('order.status') }}" class="tab">All Orders</a>
        <a href="{{ route('unpaid') }}" class="tab">Unpaid</a>
        <a href="{{ route('completed') }}" class="tab">Completed</a>
        <a href="{{ route('my-shirts') }}" class="tab active">My Shirts</a>
        <a href="{{ route('order.status.timeline') }}" class="tab">Order Status</a>
        <a href="{{ route('reviews') }}" class="tab">Reviews</a>
        <a href="{{ route('cart') }}" class="tab">Cart</a>
    </div>

    <div class="page-title-header">
        <h2>👕 My Shirts</h2>
        <a href="#" class="btn-primary" style="padding: 8px 15px; font-size: 0.9rem;">+ Start New Design</a>
    </div>

    <div class="design-grid">
        
        {{-- Custom Design Card 1 --}}
        <div class="design-card">
            <div class="design-image-wrap">
                <img src="{{ asset('FEUimages/feu customize.png') }}" alt="Design Preview 1">
            </div>
            <div class="design-info">
                <h4>Your Design (Yellow)</h4>
                <p class="design-status">Status: **Saved Draft**</p>
                <p class="design-date">Last Edited: 2 weeks ago</p>
                <div class="design-actions">
                    <button class="btn-design-action edit">Edit</button>
                    <button class="btn-design-action order">Order Now</button>
                </div>
            </div>
        </div>
        
        {{-- Custom Design Card 2 --}}
        <div class="design-card">
            <div class="design-image-wrap">
                <img src="{{ asset('FEUimages/feu custom.png') }}" alt="Design Preview 2">
            </div>
            <div class="design-info">
                <h4>Your Design (White, Black, Yellow)</h4>
                <p class="design-status">Status: **Ready to Order**</p>
                <p class="design-date">Created: October 5, 2025</p>
                <div class="design-actions">
                    <button class="btn-design-action edit">Edit</button>
                    <button class="btn-design-action order">Order Now</button>
                </div>
            </div>
        </div>

        {{-- Placeholder Card --}}
        <div class="design-card placeholder-card">
            <p>No more designs saved.</p>
            <p>Click the button above to start customizing!</p>
        </div>
        
    </div>
</div>

@endsection