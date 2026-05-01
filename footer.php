<style>
    :root {
        --sundaram-gold: #ECB52C;
        --sundaram-dark: #0f0f0f;
        --sundaram-glass: rgba(255, 255, 255, 0.03);
        --sundaram-white: #ffffff;
        --sundaram-muted: #bcbcbc;
    }

    /* Force full width and prevent overflow */
    body { overflow-x: hidden; margin: 0; padding: 0; }

    .footer-royal-wrapper {
        position: relative;
        width: 100vw; 
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        background: linear-gradient(rgba(15, 15, 15, 0.94), rgba(15, 15, 15, 0.94)), 
                    url('Assets/bm.jpg') center/cover no-repeat fixed;
        color: var(--sundaram-white);
        padding-top: 80px;
        border-top: 2px solid var(--sundaram-gold);
        box-sizing: border-box;
    }

    /* Full Width Top Glow */
    .footer-royal-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--sundaram-gold);
        box-shadow: 0 0 25px var(--sundaram-gold);
    }

    .footer-container-fluid {
        max-width: 1500px;
        margin: 0 auto;
        padding: 0 5%;
        display: grid;
        grid-template-columns: 1.4fr 0.8fr 1.2fr 1fr;
        gap: 50px;
    }

    /* Brand Section */
    .footer-brand-sec .f-logo {
        height: 110px;
        margin-bottom: 25px;
        display: block;
    }

    .footer-brand-sec p {
        color: var(--sundaram-muted);
        line-height: 1.8;
        font-size: 14px;
        margin-bottom: 25px;
    }

    /* Titles */
    .f-title {
        font-family: 'Marcellus', serif;
        font-size: 20px;
        color: var(--sundaram-gold);
        margin-bottom: 35px;
        text-transform: uppercase;
        letter-spacing: 3px;
        position: relative;
    }

    .f-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 45px;
        height: 2px;
        background: var(--sundaram-gold);
    }

    /* Quick Links */
    .f-nav { list-style: none; }
    .f-nav li { margin-bottom: 15px; }
    .f-nav li a {
        color: var(--sundaram-muted);
        text-decoration: none;
        font-size: 14px;
        transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .f-nav li a:hover {
        color: var(--sundaram-gold);
        transform: translateX(10px);
    }

    /* Contact Details */
    .f-contact-item {
        display: flex;
        gap: 15px;
        margin-bottom: 22px;
        font-size: 13px;
        color: var(--sundaram-muted);
        line-height: 1.6;
    }
    .f-contact-item i {
        color: var(--sundaram-gold);
        font-size: 18px;
        margin-top: 4px;
    }

    /* Subscription Field */
    .f-subscribe-form {
        margin-top: 25px;
        display: flex;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50px;
        padding: 5px;
        overflow: hidden;
    }
    .f-subscribe-form input {
        background: transparent;
        border: none;
        padding: 10px 15px;
        color: white;
        flex: 1;
        outline: none;
        font-size: 12px;
    }
    .f-subscribe-form button {
        background: var(--sundaram-gold);
        border: none;
        padding: 10px 20px;
        border-radius: 50px;
        color: #000;
        font-weight: 700;
        cursor: pointer;
        font-size: 11px;
    }

    /* Map Styling */
    .f-map-wrap {
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(236, 181, 44, 0.2);
        height: 200px;
        filter: grayscale(1) invert(0.92) contrast(1.1);
    }

    /* Bottom Bar */
    .footer-bottom-bar {
        margin-top: 80px;
        padding: 30px 5%;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 13px;
        color: #888;
    }

    .ak-credits a {
        color: var(--sundaram-gold);
        text-decoration: none;
        font-weight: 700;
    }
    .ak-credits i { color: #ff3333; margin: 0 5px; animation: pulse 1.5s infinite; }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    @media (max-width: 1024px) { .footer-container-fluid { grid-template-columns: 1fr 1fr; gap: 40px; } }
    @media (max-width: 768px) {
        .footer-container-fluid { grid-template-columns: 1fr; text-align: center; }
        .f-title::after { left: 50%; transform: translateX(-50%); }
        .f-nav li a { justify-content: center; }
        .f-contact-item { justify-content: center; }
        .footer-bottom-bar { flex-direction: column; gap: 15px; text-align: center; }
        .footer-brand-sec .f-logo { margin: 0 auto 25px; }
    }
</style>

<footer class="footer-royal-wrapper">
    <div class="footer-container-fluid">
        
        <div class="footer-brand-sec">
            <img src="Assets/logo.png" 
                 alt="Saloon in Jaipur, Salon in Jaipur, Salun in Jaipur" 
                 title="Sundaram Salon - Best Salon in Jaipur" 
                 class="f-logo">
            <p>Experience the ultimate in luxury beauty and wellness. From royal bridal transformations to world-class hair styling, we are Jaipur's premier salon destination.</p>
            
            <div class="footer-social-box" style="display: flex; gap: 15px;">
                <a href="#" title="Salon in Jaipur Instagram"><i class="fab fa-instagram fa-lg" style="color: var(--sundaram-gold);"></i></a>
                <a href="#" title="Salon in Jaipur Facebook"><i class="fab fa-facebook-f fa-lg" style="color: var(--sundaram-gold);"></i></a>
                <a href="#" title="Salon in Jaipur WhatsApp"><i class="fab fa-whatsapp fa-lg" style="color: var(--sundaram-gold);"></i></a>
            </div>
        </div>

        <div class="footer-links-sec">
            <h4 class="f-title">Quick Links</h4>
            <ul class="f-nav">
                <li><a href="index" title="Home - Best Salon in Jaipur">Home</a></li>
                <li><a href="about" title="About - Best Salon in Jaipur">About Us</a></li>
                <li><a href="services" title="Services - Best Salon in Jaipur">Services</a></li>
                <li><a href="gallery" title="Portfolio - Best Salon in Jaipur">Gallery</a></li>
                <li><a href="contact" title="Contact - Best Salon in Jaipur">Contact Us</a></li>
                <li><a href="booking" title="Salon Booking Jaipur">Salon Booking</a></li>
                <li><a href="bridal_booking" title="Bridal Makeup Jaipur">Bridal Booking</a></li>
            </ul>
        </div>

        <div class="footer-contact-sec">
            <h4 class="f-title">Reach Us</h4>
            <div class="f-contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>1st Floor, Yaspal Skyrise, Amrapali Marg, beside Tamanna tower, above Nilkamal Furniture, Nemi Nagar Extension, B Block, Vaishali Nagar, Jaipur, Rajasthan 302021</span>
            </div>
            <div class="f-contact-item">
                <i class="fas fa-phone-alt"></i>
                <span>+91 8585856832</span>
            </div>
            <div class="f-contact-item">
                <i class="fas fa-envelope-open"></i>
                <span>info@sundaramsalon.com</span>
            </div>

            <form class="f-subscribe-form" action="#" method="POST">
                <input type="email" placeholder="Subscribe for updates" required>
                <button type="submit">Join</button>
            </form>
        </div>

        <div class="footer-map-sec">
            <h4 class="f-title">Location</h4>
            <div class="f-map-wrap">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7537043029865!2d75.72845637610112!3d26.911310660149564!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db519ba89e74f%3A0xbc63e72528a21ffd!2sSundaram%20Salon%20%7C%20Best%20Luxury%20Salon%20in%20Jaipur%2C%20Makeup%2C%20Hair%20%26%20Beauty%20Parlor!5e0!3m2!1sen!2sin!4v1776775502914!5m2!1sen!2sin" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>

    </div>

    <div class="footer-bottom-bar">
        <p>© <?php echo date('Y'); ?> Sundaram Salon. All rights reserved.</p>
        <div class="ak-credits">
            Design and Developed with <i class="fas fa-heart"></i> by 
            <a href="https://akcsgroup.com" target="_blank" title="AK Consulting and Services - Web Development">AK Consulting and Services</a>
        </div>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">