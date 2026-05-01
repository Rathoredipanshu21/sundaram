<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

<style>
    /* Styling for the section matching the provided reference image */
    .seo-about-section {
        position: relative;
        width: 100%;
        background-color: #F8F5F0; /* Matching light cream background */
        font-family: 'Plus Jakarta Sans', sans-serif;
        overflow: hidden;
    }

    /* Long page section styling for dark background scrolling area */
    .long-page-content {
        position: relative;
        width: 100%;
        background-color: #111111; /* Dark theme to make text pop */
        color: #fff;
        padding: 80px 0;
        z-index: 5;
    }

    /* Base Parallax Container */
    .parallax-fixed-container {
        position: relative;
        width: 100%;
        height: auto; /* Dynamic height based on content */
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    /* Fixed Parallax Background - Uses the reference image as the base fixed image */
    .about-parallax-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('Assets/bc.jpg'); /* Base reference image with large faded face */
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        opacity: 0.15; /* Subtly fades the image to the background */
        z-index: 1;
        /* Fix performance: conditional logic will handle mobile */
        background-attachment: fixed;
    }

    /* Main Grid for content and circles */
    .about-content-grid {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr; /* Text on left, circles on right */
        gap: 50px;
        padding: 60px 20px;
        align-items: center;
    }

    /* Text Column Styles */
    .about-text h4 {
        color: #EBBC15; /* Brand pink color */
        text-transform: capitalize;
        font-weight: 500;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .about-text h2 {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.2;
        color: #111;
        margin-bottom: 20px;
        max-width: 700px;
    }

    .about-text p {
        font-size: 1rem;
        line-height: 1.7;
        color: #555;
        margin-bottom: 30px;
        max-width: 600px;
    }

    .book-now-btn {
        display: inline-flex;
        align-items: center;
        background-color: #EBBC15;
        color: white;
        padding: 14px 30px;
        text-decoration: none;
        border-radius: 4px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .book-now-btn:hover {
        background-color: #111;
        transform: translateY(-3px);
    }

    /* Circle Albums Style */
    .circles-wrapper {
        position: relative;
        height: 500px;
        width: 100%;
    }

    .circle-card {
        position: absolute;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid white; /* Adds white border to pop from background */
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }

    /* Small/Bottom Circle */
    .circle-card.circle-sm {
        width: 280px;
        height: 280px;
        bottom: 0px;
        left: 0px;
        z-index: 4;
    }

    /* Large/Top Circle */
    .circle-card.circle-lg {
        width: 320px;
        height: 320px;
        top: -30px;
        right: 0px;
        z-index: 3;
    }

    .circle-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* --- Long Scrolling Section Styling --- */
    .seo-keywords-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        max-width: 1200px;
        margin: 50px auto 0 auto;
        padding: 0 20px;
    }

    .keyword-item {
        background: rgba(255,255,255,0.05);
        padding: 20px;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .keyword-item h5 {
        color: #EBBC15;
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .keyword-item p {
        color: rgba(255,255,255,0.7);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* Responsive Mobile adjustments */
    @media (max-width: 992px) {
        /* Fix performance: Disables fixed background on mobile/tablets */
        .about-parallax-bg {
            background-attachment: scroll !important;
        }

        .about-content-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .about-text p, .about-text h2 {
            margin-left: auto; margin-right: auto;
        }

        .circles-wrapper {
            height: 450px;
            margin-top: 40px;
        }

        .circle-card.circle-sm {
            width: 220px;
            height: 220px;
            left: 5%;
        }

        .circle-card.circle-lg {
            width: 260px;
            height: 260px;
            right: 5%;
        }

        .seo-keywords-list {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .about-text h2 { font-size: 2.1rem; }
        .circles-wrapper { height: 380px; }
        .circle-card.circle-sm { width: 180px; height: 180px; }
        .circle-card.circle-lg { width: 220px; height: 220px; }
        .seo-keywords-list { grid-template-columns: 1fr; }
    }
</style>

<section class="seo-about-section">
    <div class="parallax-fixed-container">
        <div class="about-parallax-bg"></div>

        <div class="about-content-grid">
            
            <div class="about-text" data-aos="fade-right">
                <h4>A Wide Range Of Services</h4>
                <h2>Personalization Is What We Care About. We Are Here to Give You the Best Beauty Experience</h2>
                <p>
                    Only High-Quality Procedures Performed by Highly Qualified Specialists, All in One Place. No Face, Body, Arms, Legs, Hair Are the Same — Our Team Will Always Select Individual Procedures to Achieve Your Desired Results. 
                    <a href="#" style="color:#EBBC15; font-weight:700;">Find a professional salon in Jaipur.</a>
                </p>
                <a href="appointment.php" class="book-now-btn">BOOK NOW</a>
            </div>

            <div class="circles-wrapper">
                <div class="circle-card circle-lg" data-aos="fade-down" data-aos-delay="200">
                    <img src="Assets/round.jpg" alt="Bridal Makeup Jaipur">
                </div>
                <div class="circle-card circle-sm" data-aos="fade-up" data-aos-delay="400">
                    <img src="Assets/round2.avif" alt="Hair Spa Salon">
                </div>
            </div>

        </div>
    </div>

    <div class="long-page-content">
        <div class="content-container" style="text-align: center;">
            <div class="service-header" data-aos="fade-down">
                <h4 style="color: #EBBC15;">The best salon near you in Jaipur for men & women</h4>
                <h2 style="font-size: 2.8rem; font-weight: 800; margin-top: 10px;">Jaipur's Finest Beauty Solutions</h2>
                <img src="Assets/divider.png" alt="divider" style="margin-top: 15px;">
            </div>
            
            <p style="max-width: 700px; margin: 30px auto; color: rgba(255,255,255,0.7); line-height: 1.7;">
                Why are we the <strong style="color:var(--gold);">best salon in Jaipur</strong>? Because we combine global beauty trends with professional expertise. Whether you're a bride seeking the perfect look at a top <strong style="color:var(--gold);">bridal makeup center</strong> or a professional needing a quick <strong style="color:var(--gold);">haircut near you</strong>, our experts provide personalized attention.
            </p>
        </div>

        <div class="seo-keywords-list">
            <div class="keyword-item" data-aos="fade-up">
                <h5>Bridal Makeup Salon</h5>
                <p>Located in the heart of Jaipur, our <strong style="color:#EBBC15;">bridal makeup salon</strong> specialises in creating unique looks. We are recognized as the go-to <strong style="color:#EBBC15;">bridal makeup center</strong> in the city.</p>
            </div>
            <div class="keyword-item" data-aos="fade-up" data-aos-delay="100">
                <h5>Saloon in Jaipur</h5>
                <p>Searching for a <strong style="color:#EBBC15;">saloon in Jaipur</strong>? Sundaram provides premium services for men and women, ensuring a luxury experience with the <strong style="color:#EBBC15;">best stylists in Jaipur</strong>.</p>
            </div>
            <div class="keyword-item" data-aos="fade-up" data-aos-delay="200">
                <h5>Best Salon Near Me</h5>
                <p>Stop searching for <strong style="color:#EBBC15;">best salon near me</strong>. We are centrally located and easily accessible. Whether you need a simple hair cut or complex skincare, our salon provides everything.</p>
            </div>
             <div class="keyword-item" data-aos="fade-up">
                <h5>Hair Stylist in Jaipur</h5>
                <p>Experience precision with the best <strong style="color:#EBBC15;">hair stylist in Jaipur</strong>. We provide haircuts, coloring, and styling tailored to your face shape and hair texture.</p>
            </div>
            <div class="keyword-item" data-aos="fade-up" data-aos-delay="100">
                <h5>Best Salon in Jaipur</h5>
                <p>Our 5-star rating proves we are the <strong style="color:#EBBC15;">best salon in Jaipur</strong>. Visit us to elevate your grooming routine and discover personalized beauty treatments.</p>
            </div>
            <div class="keyword-item" data-aos="fade-up" data-aos-delay="200">
                <h5>Professional Services</h5>
                <p>Sundaram isn't just a <strong style="color:#EBBC15;">salon in Jaipur</strong>; it's a wellness center. Our specialists use professional-grade products for all facials and body treatments.</p>
            </div>
        </div>

        <div style="height: 150px;"></div>

        <!-- <div class="content-container" style="text-align: center; margin-top: 50px;">
             <div class="service-header" data-aos="fade-down">
                <h2 style="font-size: 2.2rem; font-weight: 800;">Jaipur's Ultimate Grooming Destination</h2>
            </div>
            
            <p style="max-width: 600px; margin: 20px auto; color: rgba(255,255,255,0.7); line-height: 1.7; font-size: 0.95rem;">
                Looking for a <strong style="color:#EBBC15;">bridal makeup center in Jaipur</strong> or a specialist for skin transformation? Sundaram provides premium solutions. Explore why we are Jaipur's top choice.
            </p>
        </div> -->
        
    </div>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 900,
        once: false,
        mirror: true
    });
</script>