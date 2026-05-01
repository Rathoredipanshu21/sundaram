<?php
include 'config/db.php';
include 'navbar.php';

$id = isset($_GET['id']) ? $_GET['id'] : die('Access Denied');
$stmt = $conn->prepare("SELECT * FROM salon_services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

if(!$service) die('Service not found');

$images = json_decode($service['images'], true);
$specialities = explode(',', $service['speciality']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $service['service_name'] ?> | Rlaunch Salon Jaipur</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --rl-red: #E32619;
            --rl-plum: #5C3749;
            --rl-peach: #FFEBE8;
            --rl-white: #ffffff;
            --rl-text: #2c2c2c;
            --rl-whatsapp: #25D366;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #fff; overflow-x: hidden; color: var(--rl-text); }

        /* --- HERO --- */
        .rl-detail-hero {
            height: 80vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('uploads/services/<?= $images[0] ?>') center/cover fixed;
            display: flex; align-items: center; justify-content: center; text-align: center; color: white;
            position: relative;
            z-index: 10;
        }
        .rl-detail-hero h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 8vw, 5rem); text-transform: uppercase; letter-spacing: 8px; }

        /* --- FALLING LEAF LAYER --- */
        #rl-leaf-layer { 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            pointer-events: none; 
            z-index: 9999; 
        }
        .rl-leaf { 
            position: absolute; 
            background: var(--rl-red); 
            opacity: 0.3; 
            border-radius: 0 100% 0 100%; 
        }

        /* --- MAIN WRAPPER WITH FIXED BC.WEBP --- */
        .rl-main-wrapper {
            position: relative;
            width: 100%;
            background-image: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.85)), url('Assets/bc.webp');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }

        /* --- WATER RIPPLE FILTER STYLE --- */
        .water-flip-effect {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            filter: url(#water-ripple);
            cursor: pointer;
        }
        .water-flip-effect:hover { transform: scale(1.03) translateY(-5px); }

        /* --- CONTENT STYLING --- */
        .rl-content-section { padding: 100px 8%; position: relative; z-index: 2; }
        .rl-flex-row { display: flex; gap: 60px; flex-wrap: wrap; }
        .rl-col-left { flex: 1.5; }
        .rl-col-right { flex: 1; }

        .rl-service-title { font-family: 'Marcellus', serif; font-size: 3.5rem; color: var(--rl-plum); margin-bottom: 20px; }
        .rl-spec-list { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 40px; }
        .rl-spec-item { border: 1px solid var(--rl-red); padding: 8px 20px; border-radius: 50px; font-size: 0.8rem; text-transform: uppercase; font-weight: 600; background: white; }

        .rl-long-desc { font-size: 1.1rem; line-height: 2; color: #333; }
        .rl-investment-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: 40px; border-radius: 24px; position: sticky; top: 120px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .rl-price-tag { font-size: 2.8rem; color: var(--rl-red); font-weight: 700; margin: 10px 0; }
        
        .rl-btn-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px; }
        .rl-action-btn { 
            display: flex; flex-direction: column; align-items: center; justify-content: center; 
            padding: 15px; border-radius: 12px; text-decoration: none; color: white; transition: 0.3s;
        }
        .rl-btn-wa { background: var(--rl-whatsapp); }
        .rl-btn-call { background: var(--rl-red); }

        /* --- PORTFOLIO --- */
        .rl-image-showcase { padding: 80px 0; background: rgba(92, 55, 73, 0.95); }
        .rl-masonry { display: grid; grid-template-columns: repeat(auto-fill, minmax(25%, 1fr)); line-height: 0; }
        .rl-masonry img { width: 100%; height: 400px; object-fit: cover; }

        @media (max-width: 992px) {
            .rl-flex-row { flex-direction: column; }
            .rl-masonry { grid-template-columns: repeat(2, 1fr); }
            .rl-investment-card { position: relative; top: 0; }
        }
    </style>
</head>
<body>

    <div id="rl-leaf-layer"></div>

    <svg style="display: none;">
        <defs>
            <filter id="water-ripple">
                <feTurbulence type="fractalNoise" baseFrequency="0.01 0.08" numOctaves="1" result="noise">
                    <animate attributeName="baseFrequency" dur="10s" values="0.01 0.08; 0.02 0.15; 0.01 0.08" repeatCount="indefinite" />
                </feTurbulence>
                <feDisplacementMap in="SourceGraphic" in2="noise" scale="0" id="ripple-displacement" />
            </filter>
        </defs>
    </svg>

    <header class="rl-detail-hero">
        <div data-aos="zoom-out">
            <p style="letter-spacing: 5px; text-transform: uppercase;">Signature Experience</p>
            <h1><?= $service['service_name'] ?></h1>
        </div>
    </header>

    <div class="rl-main-wrapper">
        <section class="rl-content-section">
            <div class="rl-flex-row">
                <div class="rl-col-left" data-aos="fade-right">
                    <h2 class="rl-service-title"><?= $service['service_name'] ?></h2>
                    <div class="rl-spec-list">
                        <?php foreach($specialities as $s): ?>
                            <span class="rl-spec-item"><?= trim($s) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="rl-long-desc">
                        <?= $service['long_description'] ?>
                    </div>
                </div>

                <div class="rl-col-right" data-aos="fade-left">
                    <div class="rl-investment-card">
                        <span style="text-transform:uppercase; letter-spacing:2px; font-size:0.8rem;">Investment Starting From</span>
                        <div class="rl-price-tag"><?= $service['price'] ?: 'Quote on Call' ?></div>
                        
                        <div class="rl-btn-grid">
                            <a href="https://wa.me/917070704281" class="rl-action-btn rl-btn-wa">
                                <i class="fab fa-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                            <a href="tel:+917070704281" class="rl-action-btn rl-btn-call">
                                <i class="fas fa-phone-alt"></i>
                                <span>Call</span>
                            </a>
                        </div>

                        <a href="booking.php?service_id=<?= $id ?>" style="display: block; background: var(--rl-plum); color: white; text-align: center; padding: 18px; border-radius: 12px; text-decoration: none; font-weight: 700; margin-top: 20px;">
                            BOOK APPOINTMENT
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="rl-image-showcase">
            <div style="text-align: center; color: white; margin-bottom: 50px;">
                <h2 style="font-family: 'Marcellus'; font-size: 2.5rem;">Visual Portfolio</h2>
                <p style="letter-spacing: 3px; font-size: 0.8rem; opacity: 0.6;">HOVER FOR WATER RIPPLE EFFECT</p>
            </div>
            <div class="rl-masonry">
                <?php foreach($images as $img): ?>
                    <img src="uploads/services/<?= $img ?>" class="water-flip-effect" alt="Transformation" data-aos="zoom-in">
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Leaf Generation Script
        function createLeaf() {
            const wrap = document.getElementById('rl-leaf-layer');
            const leaf = document.createElement('div');
            leaf.classList.add('rl-leaf');
            leaf.style.width = leaf.style.height = (Math.random() * 12 + 8) + 'px';
            leaf.style.left = Math.random() * 100 + 'vw';
            leaf.style.top = '-20px';
            wrap.appendChild(leaf);
            
            leaf.animate([
                { transform: 'translateY(0) rotate(0deg)', opacity: 0.4 },
                { transform: `translateY(110vh) rotate(${Math.random() * 360}deg)`, opacity: 0 }
            ], { 
                duration: Math.random() * 5000 + 5000, 
                easing: 'linear' 
            }).onfinish = () => leaf.remove();
        }
        setInterval(createLeaf, 800);

        // Water Ripple Script
        const filter = document.getElementById('ripple-displacement');
        document.querySelectorAll('.water-flip-effect').forEach(item => {
            item.addEventListener('mouseenter', () => {
                let val = 0;
                const intr = setInterval(() => {
                    val += 2;
                    filter.setAttribute('scale', val);
                    if(val >= 35) clearInterval(intr);
                }, 15);
            });
            item.addEventListener('mouseleave', () => {
                let val = 35;
                const intr = setInterval(() => {
                    val -= 2;
                    filter.setAttribute('scale', val);
                    if(val <= 0) {
                        filter.setAttribute('scale', 0);
                        clearInterval(intr);
                    }
                }, 15);
            });
        });
    </script>

</body>
</html>
<?php include 'footer.php'; ?>