@extends('layouts.app')

@section('title', 'My Profile')

{{-- kung gagawa ka ng nav item for Profile, ito gagamitin --}}
@section('nav-profile-active', 'nav-link active')

{{-- special class for the main tag (para ma-style sa CSS) --}}
@section('main-class', 'main-profile')

@section('content')
    <div class="profile-wrapper">

        <div class="profile-card">

            {{-- LEFT: Avatar / picture --}}
            <div class="profile-avatar-section">
                <div class="profile-avatar-circle">
                    {{-- TEMP image lang, palitan mo ng real picture path later --}}
                    <img src="{{ asset('FEUimages/default-avatar.png') }}" alt="Profile picture">
                </div>
                <button class="btn-change-photo" type="button">
                    Change Photo
                </button>
            </div>

            {{-- RIGHT: Info --}}
            <div class="profile-info-section">
                <h2 class="profile-name">Juan Dela Cruz</h2>
                <p class="profile-tagline">BSIT · FEU Cavite</p>

                <div class="profile-field">
                    <span class="profile-label">FEU Email</span>
                    <span class="profile-value">juancruz@feucavite.edu.ph</span>
                </div>

                <div class="profile-field">
                    <span class="profile-label">Role</span>
                    {{-- palitan mo lang class + text: role-student / role-faculty --}}
                    <span class="profile-pill role-student">Student</span>
                    {{-- <span class="profile-pill role-faculty">Faculty</span> --}}
                </div>

                <div class="profile-field">
                    <span class="profile-label">Contact Number</span>
                    <span class="profile-value">09XX XXX XXXX</span>
                </div>

                <div class="profile-actions">
                    <button type="button" class="btn-primary profile-edit-btn">
                        Edit Profile
                    </button>
                    <a href="{{ route('home') }}" class="btn-secondary profile-back-btn">
                        Back to Home
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
