<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Updated Color Palette per request */
            --salon-primary: #EBBC15; /* Yellow/Gold */
            --salon-black: #222222;  /* Charcoal Black */
            --salon-white: #ffffff;
            --text-gray: #555555;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            overflow-x: hidden;
            background-color: var(--salon-white);
        }

        .home-about-section {
            position: relative;
            width: 100%;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 8%;
            /* Fixed Background */
            background-image: url('Assets/home.png');
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            overflow: hidden;
        }

        /* Glassmorphism Overlay - High Professionalism */
        .home-about-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.92); 
            z-index: 1;
        }

        .about-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            width: 100%;
            max-width: 1300px;
        }

        /* --- COLLAGE ALBUM DESIGN --- */
        .collage-container {
            position: relative;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .album-stack {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .collage-img {
            position: absolute;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border: 6px solid var(--salon-white);
            transition: var(--transition);
        }

        .img-1 {
            width: 280px;
            height: 350px;
            left: 20px;
            top: 0;
            z-index: 2;
            transform: rotate(-4deg);
        }

        .img-2 {
            width: 260px;
            height: 320px;
            right: 40px;
            bottom: 10px;
            z-index: 1;
            transform: rotate(6deg);
        }

        .collage-img:hover {
            z-index: 10;
            transform: rotate(0deg) scale(1.05);
            border-color: var(--salon-primary);
        }

        /* --- CONTENT --- */
        .about-text-content .sub-title {
            color: var(--salon-primary);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            margin-bottom: 10px;
            display: block;
        }

        .about-text-content h2 {
            font-size: clamp(28px, 3vw, 42px);
            color: var(--salon-black);
            line-height: 1.2;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .about-text-content p {
            color: var(--text-gray);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .info-icons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .icon-card {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--salon-black);
            font-size: 13px;
        }

        .icon-card i {
            color: var(--salon-primary);
            font-size: 16px;
        }

        .btn-modern {
            padding: 14px 35px;
            background: var(--salon-black);
            color: var(--salon-white);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid var(--salon-black);
        }

        .btn-modern:hover {
            background: var(--salon-primary);
            color: var(--salon-black);
            border-color: var(--salon-primary);
            transform: translateY(-3px);
        }

        /* --- RESPONSIVENESS --- */
        @media (max-width: 992px) {
            .home-about-section { height: auto; padding: 60px 5%; }
            .about-grid { grid-template-columns: 1fr; text-align: center; }
            .collage-container { order: 2; height: 350px; margin-top: 30px; }
            .img-1 { left: 10%; width: 220px; height: 300px; }
            .img-2 { right: 10%; width: 200px; height: 260px; }
            .info-icons { justify-items: center; }
            .btn-modern { justify-content: center; }
        }

        @media (max-width: 480px) {
            .img-1 { left: 5%; width: 180px; }
            .img-2 { right: 5%; width: 160px; }
        }
    </style>
</head>
<body>

<section class="home-about-section">
    <div class="about-grid">
        
        <div class="collage-container" data-aos="fade-right" data-aos-duration="1200">
            <div class="album-stack">
                <img src="Assets/home-about.jpeg" alt="Salon 1" class="collage-img img-1">
                <img src="Assets/home2.jpeg" alt="Salon 2" class="collage-img img-2">
            </div>
        </div>

        <div class="about-text-content" data-aos="fade-left" data-aos-duration="1200">
            <span class="sub-title">Premium Experience</span>
            <h2>Luxury Redefined at <span style="color: var(--salon-primary);">Sundaram Salon</span></h2>
            <p>
                Experience the pinnacle of luxury hair and skin care. Our Dhanbad-based sanctuary offers 
                bespoke treatments designed by industry experts. We blend artistic vision with premium 
                products to ensure every visit leaves you feeling confident.
            </p>

            <div class="info-icons">
                <div class="icon-card"><i class="fas fa-magic"></i> Specialized Makeup</div>
                <div class="icon-card"><i class="fas fa-cut"></i> Expert Hair Styling</div>
                <div class="icon-card"><i class="fas fa-spa"></i> Luxury Skincare</div>
                <div class="icon-card"><i class="fas fa-award"></i> Awarded Artists</div>
            </div>

            <a href="about" class="btn-modern">
                Learn More About Us <i class="fas fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        offset: 50,
        duration: 1000,
        once: true,
    });
</script>

</body>
</html>