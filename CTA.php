<style>
    /* Scoped container to prevent interference with other elements */
    .sundram-cta-wrapper {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .whatsapp-floating-btn {
        width: 65px;
        height: 65px;
        background-color: #25d366; /* Official WhatsApp Green */
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        position: relative;
        transition: all 0.4s ease;
    }

    /* Professional Golden Glowing Border Effect */
    .whatsapp-floating-btn::before {
        content: '';
        position: absolute;
        inset: -5px;
        border: 2px solid #EBBC14; /* Your Brand Gold */
        border-radius: 50%;
        animation: sundram-gold-glow 2s infinite;
        opacity: 0;
    }

    .whatsapp-floating-btn:hover {
        transform: scale(1.1) translateY(-5px);
        background-color: #ffffff;
        color: #25d366;
    }

    /* Smooth Bouncing Animation */
    .whatsapp-floating-btn i {
        animation: sundram-icon-bounce 3s infinite;
    }

    @keyframes sundram-gold-glow {
        0% {
            transform: scale(0.9);
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(235, 188, 20, 0.7);
        }
        70% {
            transform: scale(1.2);
            opacity: 0.3;
            box-shadow: 0 0 0 15px rgba(235, 188, 20, 0);
        }
        100% {
            transform: scale(1.3);
            opacity: 0;
        }
    }

    @keyframes sundram-icon-bounce {
        0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
        40% {transform: translateY(-5px);}
        60% {transform: translateY(-3px);}
    }

    /* Responsive adjustment for small screens */
    @media (max-width: 768px) {
        .sundram-cta-wrapper {
            bottom: 20px;
            right: 20px;
        }
        .whatsapp-floating-btn {
            width: 55px;
            height: 55px;
            font-size: 28px;
        }
    }
</style>

<div class="sundram-cta-wrapper">
    <a href="https://wa.me/918585856832?text=Hello%20Sundaram%20Salon,%20I%20would%20like%20to%20book%20an%20appointment." 
       class="whatsapp-floating-btn" 
       target="_blank" 
       title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>