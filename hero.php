<?php 
include 'config/db.php'; 

// Fetch all banners from database
$banners = mysqli_query($conn, "SELECT * FROM hero_banners ORDER BY id DESC");
?>

<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<style>
    :root {
        --primary-gold: #EBBB15;
        --dark-bg: #111111;
    }

    .hero-section {
        height: 70vh;
        width: 100%;
        overflow-x: hidden;
        position: relative;
        background: var(--dark-bg);
    }

    .swiper {
        width: 100%;
        height: 100%;
    }

    .swiper-slide {
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .slide-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        z-index: 1;
        transition: transform 6s ease; /* Slow zoom animation */
        transform: scale(1);
    }

    /* Zoom effect when slide is active */
    .swiper-slide-active .slide-bg {
        transform: scale(1.15);
    }

    .slide-bg::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.3) 100%);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 0 8%;
        color: #fff;
    }

    .hero-content h1 {
        font-size: 3.8rem;
        font-weight: 800;
        line-height: 1.1;
        margin: 0 0 15px 0;
        text-transform: capitalize;
    }

    .hero-content p {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.8);
        margin: 0 0 35px 0;
        max-width: 550px; 
        line-height: 1.6;
        border-left: 3px solid var(--primary-gold);
        padding-left: 20px;
    }

    .btn-row {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .btn-main {
        background: var(--primary-gold);
        color: #111;
        padding: 14px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 2px solid var(--primary-gold);
        font-size: 0.9rem;
        text-transform: uppercase;
    }

    .btn-outline {
        background: rgba(255,255,255,0.1);
        color: #fff;
        padding: 14px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s ease;
        border: 2px solid rgba(255,255,255,0.5);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
        text-transform: uppercase;
        backdrop-filter: blur(5px);
    }

    .btn-main:hover, .btn-outline:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* Mobile Responsive - Fully Centered */
    @media (max-width: 768px) {
        .hero-section { height: 75vh; }
        
        .slide-bg::after {
            background: rgba(0,0,0,0.6); /* Even darkening for centered text */
        }

        .hero-content { 
            padding: 0 5%; 
            text-align: center; /* Centering text */
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-content h1 { font-size: 2.2rem; width: 100%; }

        .hero-content p { 
            font-size: 1rem; 
            max-width: 100%; 
            border-left: none; /* Removing border for center alignment */
            padding-left: 0;
            border-top: 2px solid var(--primary-gold); /* Adding top border for style */
            padding-top: 15px;
        }

        .btn-row { 
            flex-direction: column; 
            width: 100%; 
            align-items: center; /* Centering buttons */
        }

        .btn-main, .btn-outline { 
            width: 90%; 
            justify-content: center; 
        }
    }
</style>

<div class="hero-section">
    <div class="swiper myHeroSwiper">
        <div class="swiper-wrapper">
            <?php while($row = mysqli_fetch_assoc($banners)): ?>
            <div class="swiper-slide">
                <div class="slide-bg" style="background-image: url('uploads/hero-banner/<?php echo $row['banner_image']; ?>');"></div>
                
                <div class="hero-content">
                    <h1 data-aos="fade-up" data-aos-duration="1000">
                        <?php echo $row['heading']; ?>
                    </h1>

                    <p data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                        <?php echo $row['description']; ?>
                    </p>
                    
                    <div class="btn-row" data-aos="fade-up" data-aos-delay="600">
                        <a href="appointment.php" class="btn-main">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </a>
                        <a href="contact.php" class="btn-outline">
                            <i class="fas fa-paper-plane"></i> Contact Us Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ 
        duration: 1000, 
        once: true 
    });

    const swiper = new Swiper('.myHeroSwiper', {
        loop: true,
        speed: 1500, /* Smooth transition speed */
        autoplay: { 
            delay: 5000, 
            disableOnInteraction: false 
        },
        effect: 'fade',
        fadeEffect: { 
            crossFade: true 
        },
        on: {
            slideChangeTransitionStart: function () {
                // Triggering AOS again for each slide change
                AOS.refresh();
            }
        }
    });
</script>