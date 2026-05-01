<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
    :root {
        --gold: #EBBC15;
        --dark: #222222;
        --white: #ffffff;
    }

    /* Smooth Scroll Functionality */
    html {
        scroll-behavior: smooth;
    }

    .luxury-detail-page {
        position: relative;
        width: 100%;
        overflow: hidden; /* Fixed overflow-x hidden */
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--dark);
    }

    /* Fixed Parallax Background with reduced padding */
    .fixed-bg-section {
        position: relative;
        width: 100%;
        min-height: auto; /* Removed 100vh to fix spacing */
        background-image: url('Assets/bg.jpeg'); 
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0; /* Reduced top/bottom padding */
    }

    .fixed-bg-section::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(34, 34, 34, 0.90); 
        z-index: 1;
    }

    .content-container {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        color: var(--white);
    }

    /* Floating Leaves Animation */
    .leaf-asset {
        position: absolute;
        z-index: 3;
        pointer-events: none;
        width: 60px;
        opacity: 0.6;
    }

    .leaf1 { top: 5%; left: 2%; animation: float 6s infinite ease-in-out; }
    .leaf2 { top: 30%; right: 2%; animation: float 8s infinite ease-in-out reverse; }
    .leaf3 { bottom: 5%; left: 10%; animation: float 7s infinite ease-in-out; }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(10deg); }
    }

    .luxury-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
    }

    .luxury-text h4 {
        color: var(--gold);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .luxury-text h2 {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 20px;
    }

    .luxury-text p {
        font-size: 1rem;
        line-height: 1.6;
        color: rgba(255,255,255,0.8);
        margin-bottom: 25px;
        max-width: 500px;
    }

    .feature-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 20px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .feature-item i {
        color: var(--gold);
    }

    .luxury-image-wrapper {
        position: relative;
        padding: 10px;
    }

    .luxury-image-wrapper img {
        width: 100%;
        border-radius: 15px;
        border: 1px solid rgba(235, 188, 21, 0.3);
        box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    }

    .experience-card {
        position: absolute;
        bottom: 0px;
        right: 0px;
        background: var(--gold);
        color: var(--dark);
        padding: 15px 25px;
        border-radius: 10px;
        text-align: center;
        font-weight: 800;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* Mobile Responsive - No Excess Space */
    @media (max-width: 992px) {
        .fixed-bg-section { padding: 30px 0; }
        .luxury-grid { grid-template-columns: 1fr; text-align: center; gap: 30px; }
        .luxury-text h2 { font-size: 2rem; }
        .luxury-text p { margin-left: auto; margin-right: auto; }
        .feature-list { justify-content: center; }
        .experience-card { position: relative; right: 0; bottom: 0; margin-top: 20px; width: 100%; }
        .leaf-asset { display: none; } /* Better UX for mobile space */
    }
</style>

<section class="luxury-detail-page">
    <img src="Assets/leaf2.png" class="leaf-asset leaf1" alt="leaf">
    <img src="Assets/leaf2.png" class="leaf-asset leaf2" alt="leaf">
    <img src="Assets/leaf2.png" class="leaf-asset leaf3" alt="leaf">

    <div class="fixed-bg-section">
        <div class="content-container">
            <div class="luxury-grid">
                
                <div class="luxury-text" data-aos="fade-right">
                    <h4>The Art of Grooming</h4>
                    <h2>Luxury Meets <br><span style="color:var(--gold)">Personalized Perfection</span></h2>
                    <p>
                        Beyond our premium services, we offer an environment of tranquility. Our specialists utilize world-class products to ensure your hair, skin, and soul feel rejuvenated.
                    </p>
                    
                    <div class="feature-list">
                        <div class="feature-item"><i class="fas fa-crown"></i> Expert Stylists</div>
                        <div class="feature-item"><i class="fas fa-magic"></i> Premium Products</div>
                        <div class="feature-item"><i class="fas fa-heart"></i> Client Comfort</div>
                        <div class="feature-item"><i class="fas fa-star"></i> 5-Star Reviews</div>
                    </div>

                    <div style="margin-top: 30px;">
                        <a href="contact.php" style="background:var(--gold); color:var(--dark); padding:12px 35px; border-radius:5px; text-decoration:none; font-weight:800; text-transform:uppercase; transition:0.3s; font-size: 0.85rem;">
                            Explore More Services
                        </a>
                    </div>
                </div>

                <div class="luxury-image-wrapper" data-aos="zoom-in" data-aos-delay="200">
                    <img src="Assets/rightc.jpeg" alt="Salon Interior">
                    <div class="experience-card">
                        <div style="font-size: 0.7rem; text-transform: uppercase;">Since 2010</div>
                        <div style="font-size: 1.2rem;">15+ Years of Trust</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true
    });
</script>