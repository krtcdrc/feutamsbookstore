@extends('layouts.app')

@section('title', 'Customize Shirt')

{{-- Use main-full-width class if needed, or stick to main-customize --}}
@section('main-class', 'main-customize')

@section('content') {{-- Use 'content' since your app.blade.php uses @yield('content') --}}
<div class="customize-container" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1>Design Your T-Shirt</h1>

    {{-- The floating cart icon --}}
    {{-- Removed position: absolute; right: 20px; top: 20px; from the span itself to place it relative to the container --}}
    <span class="cart-icon-float" style="float: right; font-size: 24px; z-index: 10;">🛒</span>
    
    {{-- CRITICAL FIX: Inline Flexbox to force two-column layout --}}
    <div class="customization-area" 
        style="
            display: flex; 
            gap: 30px; 
            margin-top: 20px; 
            /* Added flex-wrap for responsiveness on smaller screens */
            flex-wrap: wrap; 
            
            /* Background Styles from raw */
            background-image: url('{{ asset("FEUimages/FEUBGG.png") }}'); 
            background-size: cover; 
            background-position: center bottom; 
            background-color: rgba(206, 228, 206, 0.7); 
            background-blend-mode: overlay; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        ">
        
        {{-- 1. Customization Options Sidebar (Left Column) --}}
        <div class="options-sidebar" 
            style="
                 /* MODIFIED: Changed fixed width to max-width and added flex: 1 for better flow */
                max-width: 350px; 
                 flex: 1 1 300px; /* flex-grow: 1, flex-shrink: 1, basis: 300px */
                padding: 20px; 
                background: rgba(255, 255, 255, 0.9); 
                border-radius: 15px; 
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            ">
            
            {{-- Shirt Colors --}}
            <h3>🎨 Shirt Colors</h3>
            <div class="color-options" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <div class="color-swatch green active" data-color="green" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: green; border: 2px solid transparent;"></div>
                <div class="color-swatch yellow" data-color="yellow" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: yellow; border: 2px solid transparent;"></div>
                <div class="color-swatch black" data-color="black" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: black; border: 2px solid transparent;"></div>
                <div class="color-swatch white" data-color="white" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: white; border: 1px solid #ccc;"></div>
            </div>

            {{-- LOGOS --}}
            <h3>🛡️ Logos</h3>
            <div class="logo-options" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <img src="{{ asset("FEUimages/feu_logo_1.png") }}" alt="FEU Logo" class="logo-option active" style="width: 50px; height: 50px; cursor: pointer; border: 2px solid #38a169; border-radius: 5px; opacity: 1.0;">
                <img src="{{ asset("FEUimages/tamaraw_logo.png") }}" alt="Tamaraw Logo" class="logo-option" style="width: 50px; height: 50px; cursor: pointer; opacity: 0.7; border: 2px solid transparent; border-radius: 5px;">
                <img src="{{ asset("FEUimages/feu_mascot_mini.png") }}" alt="Mascot Logos" class="logo-option" style="width: 50px; height: 50px; cursor: pointer; opacity: 0.7; border: 2px solid transparent; border-radius: 5px;">
            </div>

            {{-- CUSTOM TEXT INPUT --}}
            <h3>✍️ Custom Text</h3>
            <div class="text-input-group" style="margin-bottom: 20px;">
                <input type="text" id="custom-text-input" placeholder="Enter your text here (e.g., TEAM TAMS)" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
                <button id="add-text-button" class="btn-primary" style="margin-top: 10px; width: 100%; padding: 10px; background-color: #38a169; color: white; border: none; border-radius: 5px; cursor: pointer;">Add Text to Shirt</button>
            </div>

            {{-- FONT Styles --}}
            <h3>✒️ Fonts</h3>
            <div class="font-options" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
                <button class="font-button active" data-font="Arial" style="border: 2px solid #38a169; padding: 5px 10px; border-radius: 5px; cursor: pointer; background-color: #e6f1ec;">Arial (Default)</button>
                <button class="font-button" data-font="Poppins" style="padding: 5px 10px; border-radius: 5px; cursor: pointer; border: 1px solid #ccc; background-color: white;">Poppins</button>
                <button class="font-button" data-font="Times New Roman" style="padding: 5px 10px; border-radius: 5px; cursor: pointer; border: 1px solid #ccc; background-color: white;">Times New Roman</button>
                <button class="font-button" data-font="Verdana" style="padding: 5px 10px; border-radius: 5px; cursor: pointer; border: 1px solid #ccc; background-color: white;">Verdana</button>
            </div>

            {{-- TEXT COLOR --}}
            <h3>🌈 Text Color</h3>
            <div class="color-options text-color-options" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <div class="color-swatch text-color-swatch active" data-color="black" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: black; border: 2px solid #38a169;"></div>
                <div class="color-swatch text-color-swatch" data-color="white" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: white; border: 1px solid #ccc;"></div>
                <div class="color-swatch text-color-swatch" data-color="gold" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: #F3D53B; border: 2px solid transparent;"></div>
                <div class="color-swatch text-color-swatch" data-color="green" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer; background-color: #006600; border: 2px solid transparent;"></div>
            </div>

            {{-- Note Box --}}
            <div class="note-box" style="margin-top: 20px; padding: 10px; border: 1px solid #ffcc00; border-radius: 5px; background-color: #fffacd;">
                <strong>📝 Important Note:</strong>
                <p style="margin: 0;">All submitted designs will be reviewed by our staff and admin for approval. You will receive an update once your design has been checked and confirmed.</p>
            </div>
            
        </div>

        {{-- 2. Shirt Viewport (Right Column - Center Design Area) --}}
        <div class="shirt-viewport" 
            style="
                 /* MODIFIED: Added min-width to ensure it takes up enough space */
                 flex: 2 1 400px; /* flex-grow: 2, flex-shrink: 1, basis: 400px (ensuring it's bigger than sidebar) */
                 min-width: 400px; /* Minimum width for the viewport itself */
                display: flex; 
                flex-direction: column; 
                align-items: center; 
                background: rgba(255, 255, 255, 0.9); 
                border-radius: 15px; 
                padding: 20px;
                position: relative;
            ">
            
            <div class="model-frame" 
                style="
                    position: relative; 
                     width: 100%; /* Changed from 90% to 100% of the viewport container */
                     max-width: 500px; /* Increased max-width for the shirt image */
                    height: auto; 
                    display: flex; 
                    justify-content: center; 
                    align-items: flex-start; 
                    margin-bottom: 20px;
                ">
                
                {{-- Shirt Model Images --}}
                <img src="{{ asset("FEUimages/shirt_front_green.png") }}" alt="Shirt Front View" class="shirt-model active-view" id="shirt-front" data-view="front" style="width: 100%; height: auto;">
                <img src="{{ asset("FEUimages/shirt_back_green.png") }}" alt="Shirt Back View" class="shirt-model hidden-view" id="shirt-back" data-view="back" style="display: none; width: 100%; height: auto;">
                <img src="{{ asset("FEUimages/shirt_side_green.png") }}" alt="Shirt Side View" class="shirt-model hidden-view" id="shirt-side" data-view="side" style="display: none; width: 100%; height: auto;">
                
                {{-- Placeholder for Custom Text/Logo Overlay --}}
                <div class="design-overlay" 
                    style="
                        position: absolute; 
                         width: 50%; /* Adjusted design area width to be relative to the shirt model */
                         height: 40%; /* Adjusted design area height */
                        top: 30%; 
                        left: 50%; 
                        transform: translateX(-50%); 
                        z-index: 10; 
                        pointer-events: none; 
                         /* Removed temporary debug border: border: 2px dashed rgba(255, 0, 0, 0.5); */
                        display: flex;
                        justify-content: center;
                        align-items: center;
                    ">
                        <div class="design-element logo-element" data-type="logo" style="max-width: 100%; max-height: 100%;">
                            {{-- Default Logo Image --}}
                            <img src="{{ asset("FEUimages/feu_logo_1.png") }}" alt="FEU Logo" style="width: auto; height: auto; max-width: 100%; max-height: 100%;">
                        </div>
                </div>
            </div>
            
            {{-- View Switcher Buttons --}}
            <div class="view-switcher" style="display: flex; gap: 10px; margin-top: 20px;">
                <button data-target="front" class="active" style="padding: 10px 20px; background-color: #38a169; color: white; border: none; border-radius: 5px; cursor: pointer;">Front</button>
                <button data-target="back" style="padding: 10px 20px; background-color: #ddd; color: #333; border: none; border-radius: 5px; cursor: pointer;">Back</button>
                <button data-target="side" style="padding: 10px 20px; background-color: #ddd; color: #333; border: none; border-radius: 5px; cursor: pointer;">Side</button>
            </div>
        </div>
    </div>
    
    {{-- Confirm Button (Placed outside the customization-area div) --}}
    <button class="btn-confirm-design" style="margin-top: 20px; padding: 15px 30px; font-size: 1.1em; background-color: #004d40; color: white; border: none; border-radius: 8px; cursor: pointer; display: block; width: 100%;">CONFIRM YOUR DESIGN</button>

</div>

{{-- JAVASCRIPT FOR CUSTOMIZATION LOGIC (No changes needed here unless styling breaks the logic) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const colorSwatches = document.querySelectorAll('.color-swatch:not(.text-color-swatch)');
        const shirtModels = document.querySelectorAll('.shirt-model');
        const designOverlay = document.querySelector('.design-overlay');
        const assetPathBase = "{{ asset('FEUimages/shirt_') }}"; 
        const logoOptions = document.querySelectorAll('.logo-option');
        const customTextInput = document.getElementById('custom-text-input');
        const addTextButton = document.getElementById('add-text-button');
        const fontButtons = document.querySelectorAll('.font-button');
        const textColorSwatches = document.querySelectorAll('.text-color-swatch');
        const viewSwitchers = document.querySelectorAll('.view-switcher button'); // Added this one
        
        // Function to update button active styles
        function updateButtonStyles() {
            // Update view switcher styles
            viewSwitchers.forEach(btn => {
                if (btn.classList.contains('active')) {
                    btn.style.backgroundColor = '#38a169';
                    btn.style.color = 'white';
                } else {
                    btn.style.backgroundColor = '#ddd';
                    btn.style.color = '#333';
                }
            });
            
            // Update font button styles
            fontButtons.forEach(btn => {
                if (btn.classList.contains('active')) {
                    btn.style.border = '2px solid #38a169';
                    btn.style.backgroundColor = '#e6f1ec';
                } else {
                    btn.style.border = '1px solid #ccc';
                    btn.style.backgroundColor = 'white';
                }
            });

            // Update shirt color swatches (non-text)
            colorSwatches.forEach(swatch => {
                if (swatch.classList.contains('active')) {
                    swatch.style.border = '2px solid #38a169';
                } else {
                    swatch.style.border = swatch.getAttribute('data-color') === 'white' ? '1px solid #ccc' : '2px solid transparent';
                }
            });

            // Update text color swatches
            textColorSwatches.forEach(swatch => {
                if (swatch.classList.contains('active')) {
                    swatch.style.border = '2px solid #38a169';
                } else {
                    swatch.style.border = swatch.getAttribute('data-color') === 'white' ? '1px solid #ccc' : '2px solid transparent';
                }
            });
        }

        let currentFont = document.querySelector('.font-button.active')?.getAttribute('data-font') || 'Arial';
        let currentColor = document.querySelector('.text-color-swatch.active')?.getAttribute('data-color') || 'black';

        // Helper function to update/create the design text element
        function updateDesignText() {
            let textElement = designOverlay.querySelector('.text-element');

            if (customTextInput.value.trim() === '') {
                if (textElement) textElement.remove();
                // If text is cleared, and no logo is active, re-add the default logo
                const activeLogo = document.querySelector('.logo-option.active');
                if (!designOverlay.querySelector('.logo-element') && activeLogo) {
                    const logoSrc = activeLogo.getAttribute('src');
                    const logoElement = document.createElement('div');
                    logoElement.classList.add('design-element', 'logo-element');
                    logoElement.style.cssText = 'max-width: 100%; max-height: 100%;';
                    logoElement.innerHTML = `<img src="${logoSrc}" alt="Design Logo" style="width: auto; height: auto; max-width: 100%; max-height: 100%;">`;
                    designOverlay.appendChild(logoElement);
                }
                return;
            }

            // Remove logo if text is being added/updated
            designOverlay.innerHTML = ''; 
            
            textElement = document.createElement('div');
            textElement.classList.add('design-element', 'text-element');
            textElement.setAttribute('data-type', 'text');
            textElement.style.cssText = 'width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; text-align: center;';

            const p = document.createElement('p');
            p.textContent = customTextInput.value.toUpperCase();
            p.style.cssText = `font-family: ${currentFont}; color: ${currentColor}; font-size: 20px; font-weight: 700; margin: 0; white-space: pre-wrap; word-break: break-word;`;
            
            textElement.appendChild(p);
            designOverlay.appendChild(textElement);
        }

        // --- 1. HANDLE SHIRT COLOR CHANGE ---
        colorSwatches.forEach(swatch => {
            swatch.addEventListener('click', function() {
                const newColor = this.getAttribute('data-color');
                colorSwatches.forEach(s => s.classList.remove('active'));
                this.classList.add('active');
                shirtModels.forEach(model => {
                    const view = model.getAttribute('data-view');
                    // Ensure the file path logic is correct: e.g., 'shirt_front_green.png'
                    model.src = assetPathBase + view + '_' + newColor + '.png';
                });
                updateButtonStyles(); // Update swatch borders
            });
        });
        
        // --- 2. HANDLE VIEW SWITCHING (using display: none/block for simplicity) ---
        viewSwitchers.forEach(button => {
            button.addEventListener('click', function() {
                const targetView = this.getAttribute('data-target');
                viewSwitchers.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                shirtModels.forEach(model => {
                    if (model.getAttribute('data-view') === targetView) {
                        model.style.display = 'block';
                    } else {
                        model.style.display = 'none';
                    }
                });
                updateButtonStyles(); // Update button colors
            });
        });

        // --- 3. HANDLE LOGO SELECTION ---
        logoOptions.forEach(logo => {
            logo.addEventListener('click', function() {
                const logoSrc = this.getAttribute('src');
                
                // Clear the text input and remove existing text element
                customTextInput.value = '';
                designOverlay.innerHTML = ''; 
                
                // Insert new logo
                const logoElement = document.createElement('div');
                logoElement.classList.add('design-element', 'logo-element');
                logoElement.style.cssText = 'max-width: 100%; max-height: 100%;';
                logoElement.innerHTML = `<img src="${logoSrc}" alt="Design Logo" style="width: auto; height: auto; max-width: 100%; max-height: 100%;">`;

                designOverlay.appendChild(logoElement);

                logoOptions.forEach(l => {
                    l.style.opacity = 0.7;
                    l.style.border = '2px solid transparent';
                    l.classList.remove('active');
                });
                this.style.opacity = 1.0;
                this.style.border = '2px solid #38a169';
                this.classList.add('active');
            });
        });
        
        // --- 4. HANDLE CUSTOM TEXT INPUT / BUTTON ---
        addTextButton.addEventListener('click', updateDesignText);
        customTextInput.addEventListener('input', updateDesignText); // Live update is better UX

        // --- 5. HANDLE FONT AND TEXT COLOR CHANGES ---
        fontButtons.forEach(button => {
            button.addEventListener('click', function() {
                currentFont = this.getAttribute('data-font');
                fontButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                updateDesignText();
                updateButtonStyles(); // Update font button styles
            });
        });

        textColorSwatches.forEach(swatch => {
            swatch.addEventListener('click', function() {
                currentColor = this.getAttribute('data-color');
                textColorSwatches.forEach(s => s.classList.remove('active'));
                this.classList.add('active');
                updateDesignText();
                updateButtonStyles(); // Update swatch borders
            });
        });
        
        // 6. Initial State: Set active styles for the default selections
        const initialLogo = document.querySelector('.logo-option.active');
        if (initialLogo) {
            initialLogo.click(); // Simulate click to render initial logo
        }

        updateButtonStyles(); // Apply initial button/swatch styles

        console.log('Customization page logic loaded and enhanced.');
    });
</script>

@endsection