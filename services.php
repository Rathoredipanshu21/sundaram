<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Sundaram Salon & Academy Jaipur</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <meta name="description" content="Experience premium beauty services at Sundaram Salon Jaipur. From HD bridal makeup to luxury hair treatments, we offer the best salon services in Vaishali Nagar.">
    <meta name="keywords" content="salon services jaipur, hair treatments jaipur, bridal makeup packages, facial treatments, luxury salon services, Sundaram Salon services">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.ripples/0.5.3/jquery.ripples.min.js"></script>

    <style>
        /* Scoped to .service-page-wrapper to prevent global style pollution */
        .service-page-wrapper {
            background-color: #0a0a0a;
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            overflow-hidden;
        }

        .service-page-wrapper #service-hero-section {
            height: 60vh;
            width: 100%;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?q=80&w=1920'); 
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .service-page-wrapper #service-hero-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(10,10,10,1));
            z-index: 1;
        }

        .service-page-wrapper .service-hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
        }

        .service-page-wrapper .service-main-container {
            padding: 80px 0;
            position: relative;
        }

        .service-page-wrapper .service-gold-glow {
            text-shadow: 0 0 20px rgba(235, 188, 20, 0.5);
        }

        .service-page-wrapper .service-divider {
            width: 100px;
            height: 2px;
            background: #EBBC14;
            margin: 20px auto;
        }

        .service-page-wrapper .service-info-card {
            background: #1a1a1a;
            border: 1px solid rgba(235, 188, 20, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .service-page-wrapper .service-info-card:hover {
            border-color: #EBBC14;
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(235, 188, 20, 0.1);
        }

        /* Fixing potential Navbar issues */
        .service-page-wrapper nav {
            background: rgba(10, 10, 10, 0.9) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(235, 188, 20, 0.1);
        }
    </style>
</head>
<body class="bg-[#0a0a0a]">

    <div class="service-page-wrapper">
        <?php include 'navbar.php'; ?>
      
        <section id="service-hero-section">
            <div class="service-hero-content px-4">
                <div class="flex justify-center items-center gap-2 text-xs uppercase tracking-[0.5em] mb-4 text-gray-300 font-bold" data-aos="fade-down">
                    <span>HOME</span>
                    <i class="fas fa-chevron-right text-[10px] text-[#EBBC14]"></i>
                    <span class="text-[#EBBC14]">SERVICES</span>
                </div>
                <h1 class="text-6xl md:text-8xl font-black uppercase mb-6 service-gold-glow" data-aos="zoom-in">
                    Our <span class="text-[#EBBC14]">Artistry</span>
                </h1>
                <p class="max-w-2xl mx-auto text-gray-300 text-lg md:text-xl font-light italic" data-aos="fade-up" data-aos-delay="200">
                    "Precision, Passion, and Premium Care for the Modern Individual."
                </p>
            </div>
        </section>

        <div class="service-main-container">
            <div class="max-w-4xl mx-auto text-center px-6 mb-20" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl font-bold mb-6 italic uppercase tracking-tighter">Luxury Redefined</h2>
                <div class="service-divider"></div>
                <p class="text-gray-400 text-lg leading-relaxed">
                    Sundaram Salon & Academy is Jaipur's premier destination for high-end grooming. 
                    We integrate international beauty standards with personalized care to deliver results that 
                    don't just look good, but feel extraordinary. Explore our suite of professional services.
                </p>
            </div>

            <div class="max-w-7xl mx-auto px-4 mb-32" data-aos="fade-up">
                <?php include 'home-services.php'; ?>
            </div>

            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div data-aos="fade-right">
                        <h3 class="text-4xl font-black mb-8 text-[#EBBC14] uppercase">Why Choose <br>Sundaram?</h3>
                        
                        <div class="space-y-8">
                            <div class="flex gap-6 service-info-card p-6 rounded-2xl">
                                <div class="text-[#EBBC14] text-3xl"><i class="fas fa-pump-soap"></i></div>
                                <div>
                                    <h4 class="text-xl font-bold mb-2">Unmatched Hygiene</h4>
                                    <p class="text-gray-400 text-sm">We strictly follow clinical-grade sanitization for all tools and stations.</p>
                                </div>
                            </div>

                            <div class="flex gap-6 service-info-card p-6 rounded-2xl">
                                <div class="text-[#EBBC14] text-3xl"><i class="fas fa-magic"></i></div>
                                <div>
                                    <h4 class="text-xl font-bold mb-2">Premium Products</h4>
                                    <p class="text-gray-400 text-sm">Using only world-class brands like L'Oréal Professionnel, Kérastase, and MAC.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative" data-aos="zoom-in-left">
                        <div class="rounded-[2rem] overflow-hidden border-2 border-[#EBBC14]/20 shadow-2xl">
                            <img src="Assets/squ.jpg" 
                                 alt="Salon Care" 
                                 class="w-full h-full object-cover filter brightness-90 hover:brightness-105 transition duration-700">
                        </div>
                        <div class="absolute -bottom-8 -left-8 bg-[#EBBC14] text-black p-6 rounded-2xl shadow-xl transform -rotate-3">
                            <span class="block font-black text-3xl">100%</span>
                            <span class="block text-xs font-bold uppercase tracking-widest">Satisfaction</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });

            // Initialize Isolated Ripples
            $('#service-hero-section').ripples({
                resolution: 512,
                dropRadius: 20,
                perturbance: 0.04,
                interactive: true
            });

            // GSAP for smooth entrance
            gsap.from(".service-hero-content h1", {
                duration: 1.5,
                y: 50,
                opacity: 0,
                ease: "power4.out"
            });
        });
    </script>
</body>
</html>