<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.ripples/0.5.3/jquery.ripples.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

<style>
    :root {
        --primary-gold: #EBBC15;
        --white: #ffffff;
    }

    #water-animation-container {
        position: relative;
        width: 100%;
        height: 75vh;
        overflow: hidden;
        /* background-image: url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?q=80&w=1920');  */
        background-image: url('Assets/home2.jpeg'); 
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        /* Allows normal scrolling while interacting with ripples */
        touch-action: manipulation; 
    }

    .water-animation-container::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1;
        pointer-events: none;
    }

    .water-content-left {
        position: relative;
        z-index: 10;
        padding-left: 8%;
        max-width: 750px;
        color: var(--white);
        pointer-events: none; 
    }

    .water-content-left h4 {
        color: var(--primary-gold);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 1rem;
    }

    .water-content-left h2 {
        font-size: 4.8rem;
        line-height: 1;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .fluid-text {
        color: var(--primary-gold);
        display: block;
    }

    .water-content-left p {
        font-size: 1.2rem;
        margin-bottom: 40px;
        color: rgba(255,255,255,0.95);
        max-width: 500px;
        line-height: 1.6;
    }

    .water-btn {
        pointer-events: auto;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: var(--primary-gold);
        color: #000;
        padding: 16px 35px;
        text-decoration: none;
        font-weight: 800;
        border-radius: 4px;
        transition: 0.3s ease;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }

    /* Mobile Responsive - Centered Content & Fixed Scroll */
    @media (max-width: 768px) {
        #water-animation-container {
            height: 70vh;
            justify-content: center; /* Center horizontally */
        }
        
        .water-content-left {
            padding: 0 10%;
            text-align: center; /* Center text align */
            max-width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center; /* Center children */
        }

        .water-content-left h2 {
            font-size: 2.8rem; /* Adjusted for smaller device visibility */
            margin-bottom: 15px;
        }

        .water-content-left p {
            font-size: 1rem; /* Proportional sizing */
            margin-bottom: 30px;
            max-width: 100%;
        }

        .water-content-left h4 {
            font-size: 0.85rem;
        }

        .water-btn {
            width: 90%;
            justify-content: center;
            padding: 15px;
        }
    }
</style>

<section id="water-animation-container" class="water-animation-container">
    <div class="water-content-left" data-aos="fade-up">
        <h4>Experience Sundaram</h4>
        <h2>Pure Elegance <span class="fluid-text">Fluid Beauty</span></h2>
        <p>
            Dive into a world of premium grooming. Interact with the water below or scroll down to explore our luxury services.
        </p>
        <a href="appointment.php" class="water-btn">
            Book Appointment <i class="fas fa-calendar-alt"></i>
        </a>
    </div>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    $(document).ready(function() {
        const $container = $('#water-animation-container');
        
        // Initialize Ripples with standard interactivity
        $container.ripples({
            resolution: 512,      
            dropRadius: 20,       
            perturbance: 0.04,    
            interactive: true
        });

        // Event listener for touch devices that allows scrolling
        $container.on('touchstart touchmove', function(e) {
            var touch = e.originalEvent.touches[0];
            // Manually drop ripples based on touch coordinates
            $container.ripples('drop', touch.pageX, touch.pageY, 20, 0.04);
            // DO NOT use preventDefault so the page remains scrollable
        });

        AOS.init({
            duration: 1000,
            once: true
        });
    });
</script>