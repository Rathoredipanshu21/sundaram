<?php
include 'config/db.php';
$services = $conn->query("SELECT id, service_name, images FROM salon_services ORDER BY id DESC");
?>

<style>
    /* Main Section Container */
    #rl-home-services { 
        --rl-gold: #b28e6f; 
        --rl-navy: #1a2b48; 
        padding: 60px 5%; 
        overflow: hidden; 
        position: relative; 
        background-color: #fff;
    }

    /* Top Corner Flower Decorations */
    .rl-flower-decor {
        position: absolute;
        pointer-events: none;
        z-index: 1;
        width: 220px; 
        opacity: 1;
    }

    .flower-left {
        top: 0;
        left: 0;
    }

    .flower-right {
        top: 0;
        right: 0;
        transform: scaleX(-1); 
    }

    /* Header Styling */
    .rl-service-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
        z-index: 10; /* Higher z-index to stay above flowers on mobile */
    }

    .rl-service-header h4 {
        color: var(--rl-gold);
        text-transform: uppercase;
        letter-spacing: 4px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 10px;
        display: block; /* Ensures visibility */
    }

    .rl-service-header h2 {
        font-size: 3.5rem;
        font-family: 'Marcellus', serif;
        color: var(--rl-navy);
        margin: 0;
        font-weight: 400;
        line-height: 1.2;
    }

    /* Divider/Underline Image */
    .header-divider {
        display: block;
        width: 300px;
        margin: 15px auto 0;
        opacity: 0.8;
    }

    /* Service Grid Layout */
    .rl-service-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
        gap: 20px; 
        position: relative;
        z-index: 2; 
    }
    
    .rl-service-card { 
        position: relative; 
        border-radius: 12px; 
        overflow: hidden; 
        height: 360px; 
        cursor: pointer; 
        transition: transform 0.4s ease;
    }
    
    .rl-service-card:hover {
        transform: translateY(-10px);
    }
    
    .rl-img-box { 
        width: 100%; 
        height: 100%; 
        position: relative; 
    }
    
    .rl-img-box img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        position: absolute; 
        transition: 0.8s cubic-bezier(0.4, 0, 0.2, 1); 
    }
    
    .rl-img-secondary { 
        opacity: 0; 
        transform: scale(1.05); 
    }
    
    .rl-service-card:hover .rl-img-primary { 
        opacity: 0; 
    }
    
    .rl-service-card:hover .rl-img-secondary { 
        opacity: 1; 
        transform: scale(1); 
    }

    .rl-card-overlay {
        position: absolute; 
        bottom: 0; 
        left: 0; 
        width: 100%;
        padding: 40px 20px 20px; 
        background: linear-gradient(transparent, rgba(0,0,0,0.85));
        color: #fff; 
        text-align: center;
    }

    .rl-card-overlay h3 { 
        font-size: 1.3rem; 
        text-transform: uppercase; 
        letter-spacing: 1px; 
        margin: 0;
        line-height: 1.2;
    }

    .rl-starting-at { 
        font-size: 0.65rem; 
        opacity: 0.9; 
        text-transform: uppercase; 
        margin-bottom: 8px; 
        display: block; 
        letter-spacing: 1px;
    }

    /* --- STYLISH PHONE SCREEN FIXES --- */
    @media (max-width: 768px) {
        #rl-home-services {
            padding: 40px 20px;
        }

        .rl-flower-decor { 
            width: 120px; /* Smaller flowers to prevent crowding */
            opacity: 0.7;
        }

        .rl-service-header {
            margin-bottom: 40px;
            padding-top: 20px; /* Adds space from the top for the header */
        }

        .rl-service-header h4 {
            font-size: 0.75rem; /* Slightly smaller for mobile elegance */
            letter-spacing: 3px;
            margin-bottom: 5px;
            text-shadow: 0 0 10px rgba(255,255,255,0.8); /* Helps visibility over flowers */
        }

        .rl-service-header h2 { 
            font-size: 2.2rem; 
            letter-spacing: 1px;
        }

        .header-divider { 
            width: 180px; 
            margin-top: 10px;
        }

        .rl-service-grid {
            gap: 15px;
        }

        .rl-service-card {
            height: 300px; /* Compact height for scrolling ease on mobile */
        }
    }

    /* Extreme Small Devices */
    @media (max-width: 480px) {
        .rl-service-header h2 { 
            font-size: 1.8rem; 
        }
        .rl-flower-decor {
            width: 100px;
        }
    }
</style>

<section id="rl-home-services">
    <img src="Assets/flower1.png" class="rl-flower-decor flower-left" alt="decor1">
    <img src="Assets/flower1.png" class="rl-flower-decor flower-right" alt="decor2">

    <div class="rl-service-header" data-aos="fade-down">
    <h4 style="color: #FF69B4; text-transform: uppercase; letter-spacing: 2px;">Premium Grooming Experience</h4>
    <h2 style="font-weight: 800; font-size: 2.5rem;">Luxury Beauty Solutions</h2>
    <img src="Assets/divider.png" class="header-divider" alt="divider">
</div>

    <div class="rl-service-grid">
        <?php while($row = $services->fetch_assoc()): 
            $imgs = json_decode($row['images'], true);
        ?>
        <div class="rl-service-card" data-aos="fade-up" onclick="window.location.href='service_details.php?id=<?= $row['id'] ?>'">
            <div class="rl-img-box">
                <img src="uploads/services/<?= $imgs[0] ?>" class="rl-img-primary" alt="<?= htmlspecialchars($row['service_name']) ?>">
                <img src="uploads/services/<?= isset($imgs[1]) ? $imgs[1] : $imgs[0] ?>" class="rl-img-secondary">
            </div>
            <div class="rl-card-overlay">
                <span class="rl-starting-at">Experience Luxury</span>
                <h3><?= htmlspecialchars($row['service_name']) ?></h3>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>