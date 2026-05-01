<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sundaram Salon | Luxury Navigation</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --salon-gold: #EBBB15;
            --salon-gold-dark: #c49b0e;
            --salon-black: #222222; 
            --salon-white: #ffffff;
            --glass-shadow: 0 12px 40px rgba(235, 187, 21, 0.4);
            --transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #fcfcfc;
            overflow-x: hidden;
        }

        /* --- CONTAINER --- */
        .navbar-salon-container {
            width: 100%;
            position: relative;
            z-index: 1000;
        }

        /* --- TOP INFO BAR --- */
        .salon-top-bar {
            background-color: #1a1a1a;
            color: var(--salon-white);
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .top-info-group { display: flex; gap: 30px; }
        .top-info-group span i { color: var(--salon-gold); margin-right: 8px; }
        .top-socials { display: flex; gap: 20px; }
        .top-socials a { color: var(--salon-white); transition: var(--transition); font-size: 14px; }
        .top-socials a:hover { color: var(--salon-gold); transform: scale(1.2); }

        /* --- MAIN HEADER --- */
        .salon-header-main {
            background: var(--salon-black);
            padding: 10px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--transition);
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
            height: 100px;
        }

        .salon-logo img {
            height: 90px;
            width: auto;
            transition: var(--transition);
            display: block;
        }

        /* --- STICKY STATE --- */
        .navbar-salon-container.is-sticky .salon-header-main {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 5px 6%;
            height: 85px;
            background: var(--salon-black); 
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: slideDown 0.5s ease-out;
        }

        .navbar-salon-container.is-sticky .salon-logo img { height: 75px; }

        @keyframes slideDown { from { transform: translateY(-100%); } to { transform: translateY(0); } }

        /* --- DESKTOP NAV --- */
        .salon-nav-menu {
            display: flex;
            list-style: none;
            gap: 2.5vw;
        }

        .salon-nav-menu a {
            text-decoration: none;
            color: var(--salon-white);
            font-weight: 600;
            font-size: clamp(11px, 0.85vw, 13px);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            padding: 5px 0;
            opacity: 0.9;
        }

        .salon-nav-menu a:hover,
        .salon-nav-menu a.active {
            opacity: 1;
            color: var(--salon-gold);
        }

        .salon-nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--salon-gold);
            transition: var(--transition);
        }

        .salon-nav-menu a:hover::after,
        .salon-nav-menu a.active::after {
            width: 100%;
        }

        /* --- BUTTONS --- */
        .salon-actions { display: flex; gap: 12px; align-items: center; }

        .btn-base {
            padding: 17px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-appointment {
            background: transparent;
            color: var(--salon-white);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .btn-appointment:hover {
            background: var(--salon-white);
            color: var(--salon-black);
        }

        /* PROFESSION BRIDAL BUTTON WITH STYLE */
        .btn-bridal {
            background: var(--salon-gold);
            color: var(--salon-black);
            box-shadow: var(--glass-shadow);
            border: 1px solid var(--salon-gold);
        }

        .btn-bridal:hover {
            transform: translateY(-3px);
            background: var(--salon-white);
            border-color: var(--salon-white);
            box-shadow: 0 15px 45px rgba(255, 255, 255, 0.2);
        }

        /* --- MOBILE TOGGLE --- */
        .salon-mobile-toggle {
            display: none;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            color: var(--salon-gold);
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            transition: var(--transition);
            z-index: 2500;
        }

        /* --- FULL SCREEN BALL MENU --- */
        .salon-side-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: var(--salon-black);
            z-index: 2000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 15px;
            clip-path: circle(0% at 90% 10%);
            transition: clip-path 0.8s cubic-bezier(0.77, 0, 0.175, 1);
            visibility: hidden;
            padding: 40px;
        }

        .salon-side-menu.active {
            clip-path: circle(150% at 90% 10%);
            visibility: visible;
        }

        .mobile-menu-logo {
            width: 120px;
            margin-bottom: 20px;
        }

        .salon-side-menu a.nav-link {
            color: var(--salon-white);
            text-decoration: none;
            font-size: 1.4rem;
            text-transform: uppercase;
            font-weight: 500;
            letter-spacing: 2px;
            transition: 0.3s;
            padding: 8px 0;
        }

        .salon-side-menu a.nav-link:hover {
            color: var(--salon-gold);
        }

        .salon-close-btn {
            position: absolute;
            top: 30px;
            right: 35px;
            font-size: 40px;
            color: var(--salon-gold);
            cursor: pointer;
        }

        .mobile-actions {
            margin-top: 30px;
            width: 100%;
            max-width: 300px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .mobile-actions .btn-base {
            justify-content: center;
            font-size: 12px;
            padding: 16px;
        }

        /* --- RESPONSIVENESS --- */
        @media (max-width: 992px) {
            .salon-top-bar { display: none; }
            .salon-nav-menu { display: none; }
            .salon-actions { display: none; } /* Hide desktop actions to use toggle */
            .salon-mobile-toggle { display: flex; }
            .salon-header-main { padding: 10px 6%; height: 85px; }
            .salon-logo img { height: 70px; }
        }
    </style>
</head>
<body>

    <div class="navbar-salon-container" id="salonNavContainer">
        <div class="salon-top-bar">
            <div class="top-info-group">
                <span><i class="fas fa-map-marker-alt"></i> Vaishali Nagar, Jaipur</span>
                <span><i class="fas fa-phone-alt"></i> +91 8585856832</span>
            </div>
            <div class="top-socials">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <header class="salon-header-main">
            <a href="index.php" class="salon-logo">
                <img src="Assets/logo.png" alt="Sundaram Salon">
            </a>

            <ul class="salon-nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>

            <div class="salon-actions">
                <a href="booking.php" class="btn-base btn-appointment">
                    <i class="fas fa-calendar-check"></i> Salon Booking
                </a>
                <a href="bridal_booking.php" class="btn-base btn-bridal">
                    <i class="fas fa-crown"></i> Bridal Booking
                </a>
            </div>

            <div class="salon-mobile-toggle" id="openMobileMenu">
                <i class="fas fa-bars-staggered"></i>
            </div>
        </header>
    </div>

    <div class="salon-side-menu" id="salonMobileMenu">
        <div class="salon-close-btn" id="closeMobileMenu">&times;</div>
        
        <img src="Assets/logo.png" alt="Sundaram Salon" class="mobile-menu-logo">
        
        <a href="index.php" class="nav-link">Home</a>
        <a href="about.php" class="nav-link">About Us</a>
        <a href="services.php" class="nav-link">Services</a>
        <a href="gallery.php" class="nav-link">Gallery</a>
        <a href="contact.php" class="nav-link">Contact Us</a>

        <div class="mobile-actions">
            <a href="booking.php" class="btn-base btn-appointment">
                <i class="fas fa-calendar-check"></i> Salon Booking
            </a>
            <a href="bridal_booking.php" class="btn-base btn-bridal">
                <i class="fas fa-crown"></i> Bridal Booking
            </a>
        </div>
    </div>

    <script>
        const container = document.getElementById('salonNavContainer');
        const openBtn = document.getElementById('openMobileMenu');
        const closeBtn = document.getElementById('closeMobileMenu');
        const mobileMenu = document.getElementById('salonMobileMenu');

        // Logic to set active class based on URL
        const currentPath = window.location.pathname.split("/").pop() || "index";
        const navLinks = document.querySelectorAll('.salon-nav-menu a, .salon-side-menu a.nav-link');
        
        navLinks.forEach(link => {
            const linkPath = link.getAttribute('href');
            if (currentPath === linkPath || (currentPath === "index" && linkPath === "index")) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        window.addEventListener('scroll', function() {
            if (window.scrollY > 80) {
                container.classList.add('is-sticky');
            } else {
                container.classList.remove('is-sticky');
            }
        });

        openBtn.onclick = () => {
            mobileMenu.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        closeBtn.onclick = () => {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = 'auto';
        };
        
        document.querySelectorAll('.salon-side-menu a').forEach(link => {
            link.onclick = () => {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = 'auto';
            };
        });
    </script>

</body>
</html>