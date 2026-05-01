<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Sundaram Salon & Academy</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.ripples/0.5.3/jquery.ripples.min.js"></script>

    <style>
        :root { --gold: #EBBC14; --black: #0a0a0a; }
        body { background-color: var(--black); color: #ffffff; font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        
        .gallery-wrapper { padding: 80px 0; }

        #gallery-hero {
            height: 60vh;
            width: 100%;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1522337660859-02fbefca4702?q=80&w=1920');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        #gallery-hero::after { content: ''; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.7); z-index: 1; }
        .hero-content { position: relative; z-index: 10; text-align: center; }

        .img-box {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(235, 188, 20, 0.1);
            transition: all 0.5s ease;
            height: 350px;
        }
        .img-box:hover { transform: translateY(-10px); border-color: var(--gold); box-shadow: 0 10px 30px rgba(235, 188, 20, 0.3); }
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.8s; }
        .img-box:hover img { transform: scale(1.1); }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section id="gallery-hero">
    <div class="hero-content">
        <div class="flex justify-center items-center gap-2 text-xs uppercase tracking-[0.5em] mb-4 text-[#EBBC14] font-bold" data-aos="fade-down">
            LUXURY PORTFOLIO
        </div>
        <h1 class="text-6xl md:text-8xl font-black uppercase" data-aos="zoom-in">Visual <span class="text-[#EBBC14]">Artistry</span></h1>
    </div>
</section>

<div class="gallery-wrapper max-w-7xl mx-auto px-6">
    <div class="text-center mb-16" data-aos="fade-up">
        <h2 class="text-3xl md:text-5xl font-bold uppercase tracking-tighter">Our <span class="text-[#EBBC14]">Masterpieces</span></h2>
        <div class="w-24 h-1 bg-[#EBBC14] mx-auto mt-4"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php
        $fetch = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($fetch)) {
            echo '
            <div class="img-box" data-aos="fade-up">
                <img src="'.$row['image_path'].'" alt="Sundaram Salon Work">
            </div>';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    $(document).ready(function() {
        AOS.init({ duration: 1000, once: true });
        $('#gallery-hero').ripples({ resolution: 512, dropRadius: 20, perturbance: 0.04 });
    });
</script>
</body>
</html>