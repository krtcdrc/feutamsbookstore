@extends('layouts.app')

@section('title', 'Log In')

@section('nav-login-active', 'active')

@section('main-class', 'main-login')

@section('content')
    <div class="login-card">
        <h2>TAMARAW LOGIN</h2>

        <form action="{{ route('login.submit') }}" method="GET" autocomplete="off">

            {{-- Hidden fake fields to trick browser autofill --}}
            <input type="text" name="fake-username" id="fake-username" autocomplete="off" style="display:none;">
            <input type="password" name="fake-password" id="fake-password" autocomplete="new-password" style="display:none;">

            <div class="form-group">
                <label for="id_number">ID Number / Email</label>
                <input 
                    type="text" 
                    id="id_number" 
                    name="id_number" 
                    placeholder="Enter your ID or Email" 
                    autocomplete="off"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Enter your password" 
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <div class="login-links">
            <a href="#" onclick="openForgotModal()">Forgot Password?</a>
            <span style="color: #666;"> | </span>
            <a href="{{ route('register') }}">Create Account (Register)</a>
        </div>
    </div>

<!-- ========================================= -->
<!--       FORGOT PASSWORD MODAL (FEU UI)      -->
<!-- ========================================= -->
<div id="forgotModal" class="fp-overlay" style="display:none;">
    <div class="fp-box">
        
        <h3 class="fp-title">FORGOT PASSWORD</h3>

        {{-- Email Input --}}
        <input type="email" class="fp-input" placeholder="email" required>

        {{-- Send Code Button --}}
        <button class="fp-btn send-btn">SEND CODE</button>

        {{-- Confirmation Code Input --}}
        <input type="text" class="fp-input" placeholder="Confirmation  Code" required>

        {{-- Log In Button --}}
        <button class="fp-btn login-btn" onclick="closeForgotModal()">LOG-IN</button>

    </div>
</div>

<style>
/* Overlay background */
.fp-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999;
}

/* Main modal box */
.fp-box {
    background: #F5FBEF;
    width: 420px;
    padding: 35px 40px;
    border-radius: 25px;
    border: 3px solid #A9C39A;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.25);
}

/* Title */
.fp-title {
    font-size: 20px;
    font-weight: 700;
    color: #8A9F51;
    margin-bottom: 20px;
}

/* Input fields */
.fp-input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 20px;
    border: none;
    background: #D9EBC6;
    margin-bottom: 18px;
    outline: none;
}

/* Buttons */
.fp-btn {
    width: 60%;
    padding: 10px 0;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    margin-bottom: 20px;
    color: white;
}

/* SEND CODE Button */
.send-btn {
    background: #4F7F33;
}

/* LOGIN Button */
.login-btn {
    background: #1F5E1F;
}
</style>

<script>
function openForgotModal() {
    document.getElementById('forgotModal').style.display = 'flex';
}

function closeForgotModal() {
    document.getElementById('forgotModal').style.display = 'none';
}
</script>


@endsection
