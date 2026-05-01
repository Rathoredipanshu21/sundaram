<?php 
include 'config/db.php'; 

$message_sent = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_inquiries (name, email, phone, subject, message) VALUES ('$name', '$email', '$phone', '$subject', '$msg')";
    if (mysqli_query($conn, $sql)) {
        $message_sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Sundaram Salon & Academy Jaipur</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.ripples/0.5.3/jquery.ripples.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        :root { 
            --gold: #EBBC14; 
            --black-grey: #1a1a1a;
            --deep-black: #0a0a0a;
            --white: #ffffff;
        }

        /* Scoped Container to prevent style bleeding */
        .contact-container {
            background-color: var(--deep-black);
            color: var(--white);
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }

        /* Hero Section with Water Effect */
        .contact-container #contact-hero-section {
            height: 60vh;
            width: 100%;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1512496015851-a90fb38ba796?q=80&w=1920');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .contact-container #contact-hero-section::after { 
            content: ''; 
            position: absolute; 
            inset: 0; 
            background: linear-gradient(to bottom, rgba(0,0,0,0.6), var(--deep-black)); 
            z-index: 1; 
        }

        .contact-container .contact-hero-content { position: relative; z-index: 10; text-align: center; }

        .contact-container .gold-glow {
            text-shadow: 0 0 20px rgba(235, 188, 20, 0.4);
        }

        /* Stylish Information Boxes */
        .contact-container .contact-info-box {
            background: var(--black-grey);
            border: 1px solid rgba(235, 188, 20, 0.1);
            padding: 35px;
            border-radius: 20px;
            transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .contact-container .contact-info-box::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; height: 60%; width: 4px;
            background: var(--gold);
            border-radius: 0 4px 4px 0;
            transition: 0.3s;
        }
        .contact-container .contact-info-box:hover {
            transform: translateY(-10px);
            border-color: var(--gold);
            box-shadow: 0 10px 30px rgba(235, 188, 20, 0.1);
        }

        /* Form Styling */
        .contact-container .contact-form-glass {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            border: 1px solid var(--black-grey);
            padding: 45px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        .contact-container .contact-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--black-grey);
            color: var(--white);
            padding: 18px 25px;
            border-radius: 15px;
            width: 100%;
            transition: 0.4s;
        }
        .contact-container .contact-input:focus {
            border-color: var(--gold);
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px rgba(235, 188, 20, 0.1);
        }

        .contact-container .contact-btn {
            background: var(--gold);
            color: var(--deep-black);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 3px;
            padding: 20px;
            border-radius: 15px;
            transition: 0.5s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .contact-container .contact-btn:hover {
            background: var(--white);
            transform: scale(1.02);
            box-shadow: 0 15px 30px rgba(235, 188, 20, 0.2);
        }

        /* Map Styling */
        .contact-container .contact-map-wrapper {
            border: 1px solid var(--black-grey);
            background: var(--black-grey);
            padding: 15px;
            border-radius: 25px;
            margin-top: 60px;
        }

        .contact-container .contact-social-btn {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: var(--black-grey);
            color: var(--gold);
            font-size: 1.4rem;
            transition: 0.4s;
            border: 1px solid rgba(235, 188, 20, 0.05);
        }
        .contact-container .contact-social-btn:hover {
            background: var(--gold);
            color: var(--deep-black);
            transform: rotate(10deg) translateY(-5px);
        }
    </style>
</head>
<body>

<div class="contact-container">
    <?php include 'navbar.php'; ?>

    <section id="contact-hero-section">
        <div class="contact-hero-content px-4">
            <div class="flex justify-center items-center gap-3 text-xs uppercase tracking-[0.6em] mb-6 text-[#EBBC14] font-black" data-aos="fade-down">
                <span class="w-8 h-[1px] bg-[#EBBC14]"></span>
                CONTACT US
                <span class="w-8 h-[1px] bg-[#EBBC14]"></span>
            </div>
            <h1 class="text-6xl md:text-9xl font-black uppercase leading-none gold-glow" data-aos="zoom-in">
                Let's <span class="text-[#EBBC14]">Talk</span>
            </h1>
            <p class="mt-8 text-gray-400 italic text-lg tracking-wide" data-aos="fade-up" data-aos-delay="200">
                Home > Contact
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-6 py-32">
        
        <?php if($message_sent): ?>
            <div class="mb-16 p-10 contact-info-box border-[#EBBC14] text-center" data-aos="zoom-in">
                <i class="fas fa-paper-plane text-[#EBBC14] text-5xl mb-5"></i>
                <h3 class="text-3xl font-black uppercase italic">Message Sent!</h3>
                <p class="text-gray-400 mt-3">We have received your inquiry. Expect a call from our expert team very soon.</p>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            
            <div class="space-y-10" data-aos="fade-right">
                <div class="mb-12">
                    <h2 class="text-5xl font-black uppercase mb-4 tracking-tighter leading-tight">Visit The <br><span class="text-[#EBBC14]">Luxury Studio</span></h2>
                    <p class="text-gray-500 font-medium">Jaipur's most trusted destination for premium grooming.</p>
                </div>

                <div class="contact-info-box">
                    <div class="flex gap-8 items-center">
                        <div class="w-16 h-16 rounded-full bg-[#EBBC14]/10 flex items-center justify-center text-[#EBBC14] text-2xl flex-shrink-0">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-xs uppercase tracking-[0.2em] text-[#EBBC14] mb-2">Location</h4>
                            <p class="text-gray-300 leading-relaxed font-semibold">
                                1st Floor, Yaspal Skyrise, Amrapali Marg, beside Tamanna tower, <br>
                                above Nilkamal Furniture, Nemi Nagar Extension, B Block, <br>
                                Vaishali Nagar, Jaipur, Rajasthan 302021
                            </p>
                        </div>
                    </div>
                </div>

                <div class="contact-info-box">
                    <div class="flex gap-8 items-center">
                        <div class="w-16 h-16 rounded-full bg-[#EBBC14]/10 flex items-center justify-center text-[#EBBC14] text-2xl flex-shrink-0">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-xs uppercase tracking-[0.2em] text-[#EBBC14] mb-2">Contact</h4>
                            <p class="text-white text-2xl font-black tracking-tighter">+91 8585856832</p>
                            <p class="text-gray-500 font-medium italic">info@sundaramsalon.com</p>
                        </div>
                    </div>
                </div>

                <div class="pt-8">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-600 mb-8">Follow Our Aesthetics</h4>
                    <div class="flex gap-5">
                        <a href="https://www.instagram.com/sundaram_salon/" target="_blank" class="contact-social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="contact-social-btn"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="contact-social-btn"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <div class="contact-form-glass" data-aos="fade-left">
                <h3 class="text-3xl font-black mb-10 uppercase italic">Inquiry <span class="text-[#EBBC14]">Form</span></h3>
                <form action="contact.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="text" name="name" placeholder="Full Name" class="contact-input" required>
                        <input type="email" name="email" placeholder="Email Address" class="contact-input" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="text" name="phone" placeholder="Phone Number" class="contact-input" required>
                        <input type="text" name="subject" placeholder="Subject" class="contact-input">
                    </div>
                    <textarea name="message" rows="5" placeholder="How can we assist you?" class="contact-input" required></textarea>
                    
                    <button type="submit" class="contact-btn w-full">
                        Submit Now <i class="fas fa-arrow-right-long"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="contact-map-wrapper shadow-[0_30px_60px_rgba(0,0,0,0.8)]" data-aos="zoom-in-up">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7537043029865!2d75.72845637610112!3d26.911310660149564!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db519ba89e74f%3A0xbc63e72528a21ffd!2sSundaram%20Salon%20%7C%20Best%20Luxury%20Salon%20in%20Jaipur%2C%20Makeup%2C%20Hair%20%26%20Beauty%20Parlor!5e0!3m2!1sen!2sin!4v1776858746750!5m2!1sen!2sin" 
                width="100%" height="550" 
                style="border:0; filter: grayscale(1) invert(0.9) contrast(1.2) brightness(0.8);" 
                allowfullscreen="" loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    $(document).ready(function() {
        AOS.init({ duration: 1200, once: true });

        // Hero Ripple Effect
        $('#contact-hero-section').ripples({
            resolution: 1024,
            dropRadius: 25,
            perturbance: 0.05,
            interactive: true
        });

        // GSAP Title Entrance
        gsap.from(".contact-hero-content h1", {
            duration: 1.8,
            y: 80,
            opacity: 0,
            ease: "power4.out"
        });
    });
</script>
</body>
</html>