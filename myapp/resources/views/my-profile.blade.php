@extends('layouts.app')

@section('title', 'User Profile')
@section('main-class', 'main-profile')

@section('content')
<div class="profile-page">
    <div class="profile-card">

        {{-- Background image of FEU building --}}
        <div class="profile-bg">
            <img src="{{ asset('FEUimages/FEUBGG.png') }}" alt="FEU Cavite Building">
        </div>

        <div class="profile-content">
            {{-- TOP: avatar + info --}}
            <div class="profile-top">
                {{-- LEFT: Avatar + Name + ID --}}
                <div class="profile-top-left">
                    <div class="profile-avatar">
                        <img src="{{ asset('FEUimages/default-avatar.png') }}" alt="User Profile">
                    </div>

                    <div class="profile-name-block">
                        <div class="profile-name">Irese Teresita</div>
                        <div class="profile-id">2023100123</div>
                        <div class="profile-edit">
                            <a href="#">edit ✏️</a>
                        </div>
                    </div>
                </div>

                {{-- MIDDLE: Email + Contact --}}
                <div class="profile-top-middle">
                    <div class="profile-line">
                        <span class="profile-label">Email:</span>
                        <span class="profile-value">loremipsum@gmail.com</span>
                    </div>
                    <div class="profile-line">
                        <span class="profile-label">Contact Number:</span>
                        <span class="profile-value">09231112223</span>
                    </div>
                </div>

                {{-- RIGHT: Role + Gender --}}
                <div class="profile-top-right">
                    <div class="profile-line">
                        <span class="profile-label">Role:</span>
                        <span class="profile-value">Student</span>
                    </div>
                    <div class="profile-line">
                        <span class="profile-label">Gender:</span>
                        <span class="profile-value">prefer not to say</span>
                    </div>
                </div>
            </div>

            <div class="profile-divider"></div>

            {{-- BOTTOM: 6 tiles --}}
            <div class="profile-tiles">
                <a href="{{ route('unpaid') }}" class="profile-tile">
                    <div class="tile-icon">💲</div>
                    <div class="tile-text">
                        <span class="tile-title">Unpaid</span>
                    </div>
                </a>

                <a href="{{ route('completed') }}" class="profile-tile">
                    <div class="tile-icon">✅</div>
                    <div class="tile-text">
                        <span class="tile-title">Completed</span>
                    </div>
                </a>

                <a href="{{ route('my-shirts') }}" class="profile-tile">
                    <div class="tile-icon">👕</div>
                    <div class="tile-text">
                        <span class="tile-title">My Shirts</span>
                    </div>
                </a>

                <a href="{{ route('order.status.timeline') }}" class="profile-tile">
                    <div class="tile-icon">❗</div>
                    <div class="tile-text">
                        <span class="tile-title">Order Status</span>
                    </div>
                </a>

                <a href="{{ route('reviews') }}" class="profile-tile">
                    <div class="tile-icon">💬</div>
                    <div class="tile-text">
                        <span class="tile-title">Reviews</span>
                    </div>
                </a>

                <a href="{{ route('cart') }}" class="profile-tile">
                    <div class="tile-icon">🛒</div>
                    <div class="tile-text">
                        <span class="tile-title">Cart</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
