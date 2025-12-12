@extends('layouts.app')

@section('title', 'Create Account')

{{-- No active navigation item for Register yet --}}

@section('main-class', 'main-register')

@section('content')
    <div class="login-card" style="padding-top: 30px; max-width: 400px; margin: 50px auto; background-color: #EBF2E5; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
        <h2 style="color: #6B8E23; margin-bottom: 25px; font-size: 1.5em; font-weight: 700; text-align: center;">SIGN UP</h2>
        
        {{-- The form action simply redirects to the products page after "signing up" --}}
        <form action="{{ route('products') }}" method="GET" style="padding: 0 20px;">
        
            <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                <div class="form-group" style="flex: 1;">
                    <input type="text" id="first_name" name="first_name" placeholder="First Name" required
                        style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; border-radius: 5px; width: 100%; box-sizing: border-box;">
                </div>
                <div class="form-group" style="flex: 1;">
                    <input type="text" id="last_name" name="last_name" placeholder="Last Name" required
                        style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; border-radius: 5px; width: 100%; box-sizing: border-box;">
                </div>
            </div>
            
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Enter email or phone number" required
                    style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; margin-bottom: 15px; border-radius: 5px; width: 100%; box-sizing: border-box;">
            </div>

            <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                <div class="form-group" style="flex: 1;">
                    <input type="password" id="password" name="password" placeholder="Password" required
                        style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; border-radius: 5px; width: 100%; box-sizing: border-box;">
                </div>
                <div class="form-group" style="flex: 1;">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required
                        style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; border-radius: 5px; width: 100%; box-sizing: border-box;">
                </div>
            </div>

            <h3 style="color: #6B8E23; margin-top: 10px; margin-bottom: 10px; font-size: 1em; font-weight: 600;">School Information</h3>
            
            <div class="form-group">
                <input type="text" id="program" name="program" placeholder="Program / Year-level" required
                    style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; margin-bottom: 15px; border-radius: 5px; width: 100%; box-sizing: border-box;">
            </div>

            <div class="form-group">
                <input type="text" id="grade_section" name="grade_section" placeholder="Grade / Section ( applicable to BED students only )"
                    style="background-color: #FFFFFF; border: 1px solid #D9E3C5; padding: 10px; margin-bottom: 20px; border-radius: 5px; width: 100%; box-sizing: border-box;">
            </div>
            
            <div class="form-group" style="font-size: 0.9em; text-align: left; margin-bottom: 30px;">
                <input type="checkbox" id="terms" name="terms" required style="margin-right: 8px;">
                <label for="terms" style="color: #555;">I confirm my details are correct and agree to the Terms and Privacy Policy</label>
            </div>

            <button type="submit" class="btn-submit" 
                style="background-color: #4CAF50; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 700; width: 100%; cursor: pointer; transition: background-color 0.3s;">
                SIGN UP
            </button>
        </form>
    </div>
@endsection