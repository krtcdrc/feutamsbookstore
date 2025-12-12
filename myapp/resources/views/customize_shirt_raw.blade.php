<div class="customize-container">
    <h1>Design Your T-Shirt</h1>

    {{-- The floating cart icon --}}
    <span class="cart-icon-float">🛒</span>
    
    {{-- CRITICAL FIX: Inline Flexbox to force two-column layout --}}
    <div class="customization-area" 
        style="display: flex; gap: 30px; margin-top: 20px; 
               background-image: url('{{ asset("FEUimages/FEUBGG.png") }}'); 
               background-size: cover; background-position: center bottom; 
               background-color: rgba(206, 228, 206, 0.7); 
               background-blend-mode: overlay; padding: 30px; border-radius: 20px; 
               box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
        
        {{-- 1. Customization Options Sidebar (Left Column) --}}
        <div class="options-sidebar" 
             style="width: 350px; flex-shrink: 0; padding: 20px; 
                    background: rgba(255, 255, 255, 0.9); border-radius: 15px; 
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            
            {{-- Shirt Colors --}}
            <h3>🎨 Shirt Colors</h3>
            <div class="color-options">
                <div class="color-swatch green active" data-color="green"></div>
                <div class="color-swatch yellow" data-color="yellow"></div>
                <div class="color-swatch black" data-color="black"></div>
                <div class="color-swatch white" data-color="white"></div>
            </div>

            {{-- FONT Styles --}}
            <h3>✒️ Fonts</h3>
            <div class="font-options">
                <button class="font-button active" data-font="Arial">Arial (Default)</button>
                <button class="font-button" data-font="Poppins">Poppins</button>
                <button class="font-button" data-font="Times New Roman">Times New Roman</button>
                <button class="font-button" data-font="Verdana">Verdana</button>
            </div>
            
            {{-- LOGOS --}}
            <h3>🛡️ Logos</h3>
            <div class="logo-options">
                {{-- Placeholder Logos (Use your actual FEU image paths) --}}
                <img src="{{ asset("FEUimages/feu_logo_1.png") }}" alt="FEU Logo" class="logo-option active">
                <img src="{{ asset("FEUimages/tamaraw_logo.png") }}" alt="Tamaraw Logo" class="logo-option">
                <img src="{{ asset("FEUimages/feu_mascot_mini.png") }}" alt="Mascot Logos" class="logo-option">
            </div>

            {{-- Note Box --}}
            <div class="note-box">
                <strong>📝 Important Note:</strong>
                <p>All submitted designs will be reviewed by our staff and admin for approval. You will receive an update once your design has been checked and confirmed.</p>
            </div>
            
        </div>

        {{-- 2. Shirt Viewport (Right Column - Center Design Area) --}}
        <div class="shirt-viewport" 
             style="flex: 1; display: flex; flex-direction: column; align-items: center; 
                    background: rgba(255, 255, 255, 0.9); border-radius: 15px; padding: 20px;">
            <div class="model-frame" 
                 style="position: relative; width: 90%; max-width: 450px; 
                        height: auto; display: flex; justify-content: center; 
                        align-items: flex-start; margin-bottom: 20px;">
                
                {{-- Front View - IMPORTANT: Add data-view and initial color suffix --}}
                <img src="{{ asset("FEUimages/shirt_front_green.png") }}" alt="Shirt Front View" class="shirt-model active-view" id="shirt-front" data-view="front">
                
                {{-- Back View - Initially hidden for simplicity --}}
                <img src="{{ asset("FEUimages/shirt_back_green.png") }}" alt="Shirt Back View" class="shirt-model hidden-view" id="shirt-back" data-view="back">

                {{-- Side View - Initially hidden for simplicity --}}
                <img src="{{ asset("FEUimages/shirt_side_green.png") }}" alt="Shirt Side View" class="shirt-model hidden-view" id="shirt-side" data-view="side">
                
                {{-- Placeholder for Custom Text/Logo Overlay --}}
                {{-- CRITICAL FIX: Inline Absolute Positioning for Design Overlay --}}
                <div class="design-overlay" 
                     style="position: absolute; width: 50%; height: 40%; top: 30%; 
                            left: 50%; transform: translateX(-50%); z-index: 10; 
                            pointer-events: none; border: 2px dashed red;">{{-- Debug border added --}}
                </div>
            </div>
            
            {{-- View Switcher Buttons --}}
            <div class="view-switcher">
                <button data-target="front" class="active">Front</button>
                <button data-target="back">Back</button>
                <button data-target="side">Side</button>
            </div>
        </div>
    </div>
    
    {{-- Confirm Button (Placed outside the customization-area div) --}}
    <button class="btn-confirm-design">CONFIRM YOUR DESIGN</button>

</div>

{{-- JAVASCRIPT FOR CUSTOMIZATION LOGIC (Remains Unchanged) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const colorSwatches = document.querySelectorAll('.color-swatch');
        const shirtModels = document.querySelectorAll('.shirt-model');
        const assetPathBase = "{{ asset('FEUimages/shirt_') }}"; // Base path: FEUimages/shirt_

        // --- Logo and Text Elements for Design Overlay ---
        const logoOptions = document.querySelectorAll('.logo-option');
        const designOverlay = document.querySelector('.design-overlay');
        const logoHtmlTemplate = (src) => `<img src="${src}" alt="Design Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">`;

        // --- 1. HANDLE COLOR CHANGE ---
        colorSwatches.forEach(swatch => {
            swatch.addEventListener('click', function() {
                const newColor = this.getAttribute('data-color');
                
                // 1. Update active state for swatches
                colorSwatches.forEach(s => s.classList.remove('active'));
                this.classList.add('active');

                // 2. Update all shirt images
                shirtModels.forEach(model => {
                    const view = model.getAttribute('data-view'); // 'front', 'back', 'side'
                    
                    // Example path: FEUimages/shirt_front_green.png
                    model.src = assetPathBase + view + '_' + newColor + '.png';
                });
            });
        });
        
        // --- 2. HANDLE VIEW SWITCHING ---
        const viewSwitchers = document.querySelectorAll('.view-switcher button');

        viewSwitchers.forEach(button => {
            button.addEventListener('click', function() {
                const targetView = this.getAttribute('data-target');

                // Update active button
                viewSwitchers.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                // Show only the targeted model
                shirtModels.forEach(model => {
                    if (model.getAttribute('data-view') === targetView) {
                        model.classList.remove('hidden-view');
                        model.classList.add('active-view');
                    } else {
                        model.classList.remove('active-view');
                        model.classList.add('hidden-view');
                    }
                });
            });
        });

        // --- 3. HANDLE LOGO SELECTION (Initial Placement) ---
        logoOptions.forEach(logo => {
            logo.addEventListener('click', function() {
                const logoSrc = this.getAttribute('src');
                designOverlay.innerHTML = logoHtmlTemplate(logoSrc);

                logoOptions.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        console.log('Customization page logic loaded.');

        // 4. Initial Design Placement (FEU Logo is active by default in HTML)
        const initialLogo = document.querySelector('.logo-option.active');
        if (initialLogo) {
            designOverlay.innerHTML = logoHtmlTemplate(initialLogo.getAttribute('src'));
        }
    });
</script>