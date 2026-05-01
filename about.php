<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Sundaram Salon & Academy Jaipur</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <meta name="description" content="Sundaram Salon is the best unisex luxury salon in Vaishali Nagar, Jaipur. Expert bridal makeup, HD makeup, and hair services.">
    <meta name="keywords" content="best salon in jaipur, bridal salon jaipur, beauty parlour jaipur, HD makeup jaipur, airbrush makeup jaipur, Sundaram Salon Jaipur, unisex salon jaipur, hair academy jaipur">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.ripples/0.5.3/jquery.ripples.min.js"></script>

    <style>
        :root {
            --gold: #EBBC14;
            --dark-grey: #222222;
            --black: #0a0a0a;
        }

        body {
            background-color: var(--black);
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }

        /* Navbar Styling */
        nav {
            background: rgba(10, 10, 10, 0.95);
            border-bottom: 1px solid rgba(235, 188, 20, 0.2);
            backdrop-filter: blur(10px);
        }

        /* Hero Section Water Effect */
        #about-hero {
            height: 60vh;
            width: 100%;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1920');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #about-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
        }

        /* Custom About Container Styles */
        .about-container {
            padding: 80px 0;
            background-color: var(--black);
        }

        .gold-glow {
            text-shadow: 0 0 15px rgba(235, 188, 20, 0.3);
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(235, 188, 20, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .card-glass:hover {
            border-color: var(--gold);
            transform: translateY(-5px);
        }

        .collage-img {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .img-hover-zoom:hover .collage-img {
            transform: scale(1.1);
        }

        .stat-item {
            border-right: 1px solid rgba(235, 188, 20, 0.2);
        }
        
        @media (max-width: 768px) {
            .stat-item { border-right: none; border-bottom: 1px solid rgba(235, 188, 20, 0.2); padding-bottom: 20px; margin-bottom: 20px; }
            .stat-item:last-child { border-bottom: none; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
  
    <section id="about-hero">
        <div class="hero-content px-4">
            <div class="flex justify-center items-center gap-2 text-xs uppercase tracking-[0.5em] mb-4 text-gray-300 font-bold" data-aos="fade-down">
                <span class="breadcrumb-item">HOME /</span>
                <span class="breadcrumb-item text-[#EBBC14]">ABOUT</span>
            </div>
            <h1 class="text-6xl md:text-8xl font-black uppercase mb-6 gold-glow" id="hero-title">
                The Luxury <br> <span class="text-[#EBBC14]">Experience</span>
            </h1>
            <p class="max-w-xl mx-auto text-gray-300 text-lg md:text-xl font-light italic" data-aos="fade-up">
                "Where perfection meets passion in the heart of Jaipur."
            </p>
        </div>
    </section>

    <div class="about-container">
        
        <div class="max-w-7xl mx-auto px-6 mb-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <h2 class="text-4xl md:text-5xl font-bold mb-8 leading-tight">
                        Redefining Beauty & <br><span class="text-[#EBBC14]">Elegance in Jaipur</span>
                    </h2>
                    <p class="text-gray-400 mb-6 leading-relaxed text-lg">
                        Sundaram Salon is one of the best beauty and hair salons in Jaipur for men and women. We are proud to have fully trained hairdressers and makeup artists with a pure combination of perfection and passion for hygiene and beauty.
                    </p>
                    <p class="text-gray-400 mb-8 leading-relaxed">
                        When it comes to coloring and haircuts, we pay close attention to every detail. Our premium solutions ensure your comfort at all times. We use only proven methods and premium products that give you the best results in your city's exclusive unisex salon.
                    </p>
                    
                    <div id="stats-counter" class="grid grid-cols-3 gap-4 border-t border-gray-800 pt-10">
                        <div class="stat-item">
                            <h3 class="text-3xl md:text-4xl font-bold text-[#EBBC14] mb-1"><span class="counter" data-target="10">0</span>+</h3>
                            <p class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Years Of Excellence</p>
                        </div>
                        <div class="stat-item px-4">
                            <h3 class="text-3xl md:text-4xl font-bold text-[#EBBC14] mb-1"><span class="counter" data-target="748">0</span>+</h3>
                            <p class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Elite Clientele</p>
                        </div>
                        <div class="stat-item px-4 border-none">
                            <h3 class="text-3xl md:text-4xl font-bold text-[#EBBC14] mb-1"><span class="counter" data-target="18">0</span>+</h3>
                            <p class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Certified Artisans</p>
                        </div>
                    </div>
                </div>

                <div class="relative h-[500px]" data-aos="zoom-in">
                    <div class="absolute top-0 right-0 w-2/3 h-4/5 overflow-hidden rounded-lg shadow-2xl z-20">
                        <img src="Assets/rightcard.jpeg" alt="Salon Interior" class="collage-img w-full h-full object-cover">
                    </div>
                    <div class="absolute bottom-0 left-0 w-2/3 h-4/5 overflow-hidden rounded-lg shadow-2xl z-10 border-4 border-[#0a0a0a]">
                        <img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?q=80&w=800" alt="Hair Styling" class="collage-img w-full h-full object-cover">
                    </div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 bg-[#EBBC14] rounded-full flex items-center justify-center z-30 shadow-[0_0_30px_rgba(235,188,20,0.4)]">
                        <span class="text-black font-black text-center text-sm leading-tight uppercase tracking-tighter">Luxury<br>Studio</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-20 bg-[#0f0f0f] rounded-[3rem] border border-gray-900 mb-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="p-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-[#EBBC1415] border border-[#EBBC1430] flex items-center justify-center rounded-2xl mb-8">
                        <i class="fas fa-gem text-[#EBBC14] text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 uppercase tracking-wider text-[#EBBC14]">Our Vision</h3>
                    <p class="text-gray-400 leading-relaxed">To become the global benchmark in luxury grooming, merging traditional hospitality with modern aesthetic technology for every client.</p>
                </div>
                <div class="p-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-[#EBBC1415] border border-[#EBBC1430] flex items-center justify-center rounded-2xl mb-8">
                        <i class="fas fa-crown text-[#EBBC14] text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 uppercase tracking-wider text-[#EBBC14]">Our Mission</h3>
                    <p class="text-gray-400 leading-relaxed">To empower individuals by enhancing their natural beauty through personalized expert care and premium products in a hygienic environment.</p>
                </div>
                <div class="p-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-[#EBBC1415] border border-[#EBBC1430] flex items-center justify-center rounded-2xl mb-8">
                        <i class="fas fa-star text-[#EBBC14] text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 uppercase tracking-wider text-[#EBBC14]">Our Scope</h3>
                    <p class="text-gray-400 leading-relaxed">Providing high-end services ranging from bridal HD makeup to professional hair design and masterclass certifications at our academy.</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pb-20">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-black uppercase mb-4" data-aos="fade-up">Our <span class="text-[#EBBC14]">Masterpieces</span></h2>
                <div class="h-1 w-24 bg-[#EBBC14] mx-auto"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="img-hover-zoom overflow-hidden rounded-3xl h-[400px] shadow-xl" data-aos="fade-right">
                    <img src="Assets/s6.png" alt="Makeup Artistry" class="collage-img w-full h-full object-cover">
                </div>
                <div class="grid grid-rows-2 gap-6" data-aos="fade-up">
                    <div class="img-hover-zoom overflow-hidden rounded-3xl shadow-xl">
                        <img src="Assets/s10.png" alt="Hair Design" class="collage-img w-full h-full object-cover">
                    </div>
                    <div class="img-hover-zoom overflow-hidden rounded-3xl shadow-xl">
                        <img src="Assets/s55.png" alt="Salon Luxury" class="collage-img w-full h-full object-cover">
                    </div>
                </div>
                <div class="img-hover-zoom overflow-hidden rounded-3xl h-[400px] shadow-xl" data-aos="fade-left">
                    <img src="Assets/s7.png" alt="Bridal Glow" class="collage-img w-full h-full object-cover">
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6">
            <div class="card-glass p-8 rounded-2xl border-none text-center italic text-gray-500 text-sm">
                Expert Bridal Makeup Jaipur | Best Hair Salon Vaishali Nagar | HD Airbrush Makeup | Top Unisex Beauty Parlour Jaipur | Sundaram Academy Grooming
            </div>
        </div>
    </div>

   <?php include 'footer.php'; ?>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({ duration: 1000, once: true });

            // Initialize Ripples on Hero
            $('#about-hero').ripples({
                resolution: 512,
                dropRadius: 20,
                perturbance: 0.04,
                interactive: true
            });

            // GSAP Animations
            gsap.registerPlugin(ScrollTrigger);

            gsap.from("#hero-title", {
                duration: 1.5,
                y: 100,
                opacity: 0,
                ease: "power4.out"
            });

            // Professional Counter Animation
            const counters = document.querySelectorAll('.counter');
            
            const animateStats = () => {
                counters.forEach(counter => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const increment = target / 100;

                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment);
                        setTimeout(animateStats, 30);
                    } else {
                        counter.innerText = target;
                    }
                });
            };

            ScrollTrigger.create({
                trigger: "#stats-counter",
                start: "top 80%",
                onEnter: () => animateStats()
            });
        });
    </script>
</body>
</html>