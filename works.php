<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<style>
    :root {
        --gold: #EBBC15;
        --dark-bg: #111111;
        --glass: rgba(255, 255, 255, 0.03);
    }

    .wow-works-container {
        background: var(--dark-bg);
        padding: 100px 0;
        overflow: hidden;
        position: relative;
        width: 100%;
        perspective: 1500px; /* Creates 3D depth */
    }

    /* Animated Reveal Text */
    .wow-title-area {
        text-align: center;
        margin-bottom: 80px;
        position: relative;
        z-index: 10;
    }

    .reveal-text {
        font-size: 4rem;
        font-weight: 900;
        color: transparent;
        background: linear-gradient(90deg, #fff, var(--gold), #fff);
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        animation: shine 3s linear infinite;
        text-transform: uppercase;
        letter-spacing: -2px;
    }

    @keyframes shine {
        to { background-position: 200% center; }
    }

    .wow-subtitle {
        color: var(--gold);
        letter-spacing: 8px;
        text-transform: uppercase;
        font-size: 0.9rem;
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
    }

    /* 3D Perspective Rows */
    .mesh-wrapper {
        display: flex;
        flex-direction: column;
        gap: 40px;
        transform: rotateX(10deg) rotateZ(-2deg); /* Unique perspective tilt */
    }

    .infinite-track {
        display: flex;
        width: max-content;
        gap: 30px;
    }

    /* Row 1: Left to Right */
    .track-left {
        animation: meshMoveLeft 40s linear infinite;
    }

    /* Row 2: Right to Left */
    .track-right {
        animation: meshMoveRight 45s linear infinite;
    }

    @keyframes meshMoveLeft {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    @keyframes meshMoveRight {
        from { transform: translateX(-50%); }
        to { transform: translateX(0); }
    }

    /* Unique Glassmorphism Card Design */
    .work-item {
        position: relative;
        width: 420px;
        height: 280px;
        background: var(--glass);
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(235, 188, 21, 0.2);
        transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .work-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: grayscale(40%) contrast(1.1);
        transition: 0.8s ease;
    }

    /* Hover State: The Reveal */
    .work-item:hover {
        transform: scale(1.05) translateY(-15px) rotateY(5deg);
        border-color: var(--gold);
        box-shadow: 0 30px 60px rgba(0,0,0,0.8), 0 0 20px rgba(235, 188, 21, 0.2);
        z-index: 50;
    }

    .work-item:hover img {
        filter: grayscale(0%) scale(1.1);
    }

    /* Floating Info Overlay */
    .work-info {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(17,17,17,0.95), transparent);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 30px;
        opacity: 0;
        transform: translateY(20px);
        transition: 0.4s ease;
    }

    .work-item:hover .work-info {
        opacity: 1;
        transform: translateY(0);
    }

    .work-info h3 {
        color: var(--gold);
        font-size: 1.5rem;
        margin: 0;
    }

    .work-tag {
        font-size: 0.8rem;
        color: #ccc;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    /* Floating Particles Background */
    .glow-dot {
        position: absolute;
        width: 4px;
        height: 4px;
        background: var(--gold);
        border-radius: 50%;
        filter: blur(2px);
        opacity: 0.3;
        z-index: 1;
    }

    /* Mobile Responsive Logic */
    @media (max-width: 768px) {
        .reveal-text { font-size: 2.2rem; }
        .mesh-wrapper { transform: none; } /* Simpler for mobile */
        .work-item { width: 300px; height: 200px; border-radius: 15px; }
        .track-left, .track-right { animation-duration: 25s; }
    }
</style>

<section class="wow-works-container">
    <div class="glow-dot" style="top:20%; left:10%;"></div>
    <div class="glow-dot" style="top:60%; left:80%;"></div>
    <div class="glow-dot" style="top:10%; left:90%;"></div>

    <div class="wow-title-area" data-aos="zoom-in">
        <span class="wow-subtitle">Crafting Transformations</span>
        <h2 class="reveal-text">Signature Works</h2>
    </div>

    <div class="mesh-wrapper">
        <div class="infinite-track track-left">
            <?php 
            // 6 Unique Images for Row 1
            $row1 = [
                ['img' => 'Assets/s1.png', 'title' => 'Golden Glow Bridal', 'tag' => 'Bridal Transformation'],
                ['img' => 'Assets/s2.png', 'title' => 'Urban Fade Master', 'tag' => 'Mens Luxury'],
                ['img' => 'Assets/s3.png', 'title' => 'Crystal Mani-Pedi', 'tag' => 'Nail Artistry'],
                ['img' => 'Assets/s4.png', 'title' => 'Hydro-Silk Facial', 'tag' => 'Skin Therapy'],
                ['img' => 'Assets/s5.png', 'title' => 'Velvet Hair Spa', 'tag' => 'Hair Wellness'],
                ['img' => 'Assets/s55.png', 'title' => 'Royal Reception', 'tag' => 'Evening Glam']
            ];
            $display1 = array_merge($row1, $row1); // Merge for infinite loop
            foreach($display1 as $item): ?>
                <div class="work-item">
                    <img src="<?= $item['img'] ?>?auto=format&fit=crop&w=600&q=80" alt="Work">
                    <div class="work-info">
                        <span class="work-tag"><?= $item['tag'] ?></span>
                        <h3><?= $item['title'] ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="infinite-track track-right">
            <?php 
            // 6 Completely Different Images for Row 2
            $row2 = [
                ['img' => 'Assets/s6.png', 'title' => 'Elite Studio Setup', 'tag' => 'Ambience'],
                ['img' => 'Assets/s65.png', 'title' => 'Classic Pompadour', 'tag' => 'Mens Style'],
                ['img' => 'Assets/s7.png', 'title' => 'Bespoke Contouring', 'tag' => 'Makeup Art'],
                ['img' => 'Assets/s8.png', 'title' => 'Organic Color Melt', 'tag' => 'Hair Coloring'],
                ['img' => 'Assets/s9.png', 'title' => 'Radiance Facial', 'tag' => 'Luxury Care'],
                ['img' => 'Assets/s10.png', 'title' => 'Modern Wave Design', 'tag' => 'Trendy Cuts']
            ];
            $display2 = array_merge($row2, $row2); 
            foreach($display2 as $item): ?>
                <div class="work-item">
                    <img src="<?= $item['img'] ?>?auto=format&fit=crop&w=600&q=80" alt="Work">
                    <div class="work-info">
                        <span class="work-tag"><?= $item['tag'] ?></span>
                        <h3><?= $item['title'] ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1200, once: true });
    
    // Optional: Smoothly pause animation on hover
    document.querySelectorAll('.infinite-track').forEach(track => {
        track.addEventListener('mouseenter', () => track.style.animationPlayState = 'paused');
        track.addEventListener('mouseleave', () => track.style.animationPlayState = 'running');
    });
</script>