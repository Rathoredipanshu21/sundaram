<?php include 'config/db.php'; ?>
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    #reels-section-root {
        --s-gold: #EBBB15;
        --s-white: #ffffff;
        --s-peach: #FFEBE8;
        padding: 80px 0;
        background: #fff;
        overflow: hidden;
    }

    .reels-slider-track {
        display: flex;
        gap: 25px;
        padding: 20px;
        overflow-x: auto;
        scroll-behavior: smooth;
        scrollbar-width: none; /* Hide scrollbar Firefox */
    }
    .reels-slider-track::-webkit-scrollbar { display: none; }

    .reel-card {
        flex: 0 0 450px; /* 16:9 Width Ratio Base */
        aspect-ratio: 16/9;
        border-radius: 24px;
        overflow: hidden;
        position: relative;
        cursor: pointer;
        background: #000;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .reel-card:hover { transform: scale(0.98); }

    .reel-card video { width: 100%; height: 100%; object-fit: cover; opacity: 0.8; }
    .reel-card:hover video { opacity: 1; }

    .reel-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.7));
        display: flex; flex-direction: column; justify-content: flex-end;
        padding: 25px; color: #fff;
    }

    .play-btn-circle {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
        width: 60px; height: 60px; background: var(--s-gold); color: #000;
        border-radius: 50%; display: flex; items-center; justify-content: center;
        font-size: 20px; opacity: 0; transition: 0.3s;
    }
    .reel-card:hover .play-btn-circle { opacity: 1; }

    /* Video Modal */
    #videoModal {
        position: fixed; inset: 0; background: rgba(0,0,0,0.95);
        z-index: 99999; display: none; padding: 40px; align-items: center; justify-content: center;
    }
    #videoModal.active { display: flex; }
    .modal-container { width: 100%; max-width: 1000px; position: relative; }
    .modal-container video { width: 100%; border-radius: 20px; box-shadow: 0 0 50px rgba(235, 187, 21, 0.3); }

    @media (max-width: 768px) {
        .reel-card { flex: 0 0 300px; }
        #videoModal { padding: 20px; }
    }
</style>

<section id="reels-section-root">
    <div class="max-w-7xl mx-auto px-6 mb-12 flex justify-between items-end">
        <div data-aos="fade-right">
            <span style="color:var(--s-gold); font-weight:800; text-transform:uppercase; letter-spacing:3px; font-size:10px;">Transformation Studio</span>
            <h2 style="font-size:3rem; font-weight:900; line-height:1; color:#222; margin-top:10px;">Stories of <span style="color:var(--s-gold)">Elegance</span></h2>
        </div>
        <div class="flex gap-4 mb-2">
            <button onclick="scrollReels(-1)" class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-yellow-500 transition-all"><i class="fa-solid fa-chevron-left"></i></button>
            <button onclick="scrollReels(1)" class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-yellow-500 transition-all"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>

    <div class="reels-slider-track" id="reelsTrack">
        <?php
        $reels = $conn->query("SELECT * FROM salon_reels WHERE status = 'active' ORDER BY id DESC");
        while($reel = $reels->fetch_assoc()): ?>
        <div class="reel-card" data-aos="fade-left" onclick="openReel('uploads/reels/<?php echo $reel['video_path']; ?>')">
            <video muted loop onmouseover="this.play()" onmouseout="this.pause()">
                <source src="uploads/reels/<?php echo $reel['video_path']; ?>" type="video/mp4">
            </video>
            <div class="play-btn-circle"><i class="fa-solid fa-play"></i></div>
            <div class="reel-overlay">
                <span style="font-size:10px; font-weight:800; text-transform:uppercase; letter-spacing:2px; color:var(--s-gold);"><?php echo $reel['title']; ?></span>
                <p style="font-size:13px; font-weight:600; opacity:0.8;">The Signature Glow • Sundaram Salon</p>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<div id="videoModal" onclick="closeReel()">
    <button class="absolute top-10 right-10 text-white text-3xl"><i class="fa-solid fa-xmark"></i></button>
    <div class="modal-container" onclick="event.stopPropagation()">
        <video id="modalVideo" controls autoplay></video>
    </div>
</div>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    function scrollReels(direction) {
        const track = document.getElementById('reelsTrack');
        track.scrollLeft += (direction * 450);
    }

    function openReel(src) {
        const modal = document.getElementById('videoModal');
        const video = document.getElementById('modalVideo');
        video.src = src;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeReel() {
        const modal = document.getElementById('videoModal');
        const video = document.getElementById('modalVideo');
        video.pause();
        video.src = "";
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
</script>