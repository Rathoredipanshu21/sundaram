<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sundaram Salon | Luxury Salon & Academy Jaipur</title>
    <meta name="description" content="Sundaram Salon & Academy - Luxury beauty services in Vaishali Nagar, Jaipur.">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Encapsulated Styles to prevent bleeding into other pages */
        #insta-gallery-wrapper {
            --insta-gold: #EBBC14;
            --insta-dark: #222222;
            background-color: #000;
            color: #fff;
            overflow-x: hidden;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        #insta-gallery-wrapper .accent-gold { color: var(--insta-gold); }
        #insta-gallery-wrapper .bg-gold { background-color: var(--insta-gold); }
        
        /* Animated Profile Ring */
        #insta-gallery-wrapper .profile-ring { 
            padding: 4px; 
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); 
            border-radius: 50%;
            animation: ring-pulse 3s infinite;
        }

        @keyframes ring-pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }

        /* Grid Item Styling */
        #insta-gallery-wrapper .instagram-grid-item { 
            position: relative; 
            width: 100%; 
            padding-bottom: 100%; 
            overflow: hidden; 
            border-radius: 8px; 
            background: var(--insta-dark); 
            border: 1px solid #333; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        }
        
        #insta-gallery-wrapper .instagram-grid-item:hover { 
            transform: scale(0.98); 
            border-color: var(--insta-gold); 
            box-shadow: 0 0 15px rgba(235, 188, 20, 0.3);
        }

        #insta-gallery-wrapper .grid-preview div { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
        }
        
        /* Modal */
        #insta-gallery-wrapper .modal-backdrop { 
            display: none; 
            align-items: center; 
            justify-content: center; 
            background: rgba(0,0,0,0.98); 
            z-index: 9999; 
            position: fixed; 
            inset: 0; 
        }
        #insta-gallery-wrapper .modal-backdrop.active { display: flex; }
        
        #insta-gallery-wrapper .btn-follow { 
            background-color: var(--insta-gold); 
            color: #000; 
            transition: all 0.3s; 
            font-weight: bold; 
        }

        #insta-gallery-wrapper .no-scrollbar::-webkit-scrollbar { display: none; }

        /* Text Typing Animation for Address */
        #insta-gallery-wrapper .typing-text {
            border-right: 2px solid var(--insta-gold);
            white-space: nowrap;
            overflow: hidden;
            width: 0;
            animation: typing 3s steps(30, end) forwards, blink 0.8s infinite;
        }

        @keyframes typing { from { width: 0 } to { width: 100% } }
        @keyframes blink { from { border-color: transparent } to { border-color: var(--insta-gold) } }
    </style>
</head>
<body id="insta-gallery-wrapper">

    <main class="max-w-4xl mx-auto pt-10 pb-12 px-4">
        <header class="flex flex-col md:flex-row items-center md:items-start mb-10" data-aos="zoom-in-up">
            <div class="md:w-1/3 flex justify-center mb-6 md:mb-0">
                <div class="profile-ring">
                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden bg-black border-2 border-black">
                        <img src="Assets/icon.png" alt="Sundaram Salon" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <section class="md:w-2/3 flex flex-col items-center md:items-start pt-2">
                <div class="flex flex-col sm:flex-row items-center gap-4 mb-4">
                    <h2 class="text-2xl font-semibold tracking-tight">sundaram_salon</h2>
                    <span class="text-blue-500 text-xl"><i class="fas fa-check-circle"></i></span>
                    <div class="flex gap-2">
                        <button class="btn-follow px-6 py-1.5 rounded-md text-sm hover:scale-105">Follow</button>
                        <button class="bg-[#333] hover:bg-[#444] px-4 py-1.5 rounded-md text-sm font-semibold transition-colors">Message</button>
                    </div>
                </div>

                <div class="flex gap-8 mb-4 text-md font-medium" data-aos="fade-up" data-aos-delay="200">
                    <span><strong class="accent-gold">128</strong> posts</span>
                    <span><strong class="accent-gold">220</strong> followers</span>
                    <span><strong class="accent-gold">23</strong> following</span>
                </div>

                <div class="text-center md:text-left" data-aos="fade-up" data-aos-delay="400">
                    <h1 class="font-bold text-lg tracking-wide uppercase">SUNDARAM SALON | ACADEMY</h1>
                    <p class="text-gray-400 font-medium">Beauty, cosmetic & personal care</p>
                    <p class="mt-1 text-gray-200">Where beauty meets perfection ✨</p>
                    <p class="text-gray-300 text-sm">💅 Hair Experts | Beauty | Nail | Makeup Experts</p>
                    
                    <div class="inline-block mt-2">
                        <p class="accent-gold text-sm font-bold flex items-center gap-2">
                            <i class="fas fa-map-marker-alt"></i> 
                            <span class="typing-text">Vaishali Nagar, Jaipur, Rajasthan</span>
                        </p>
                    </div>
                </div>
            </section>
        </header>

        <div class="flex gap-6 mb-10 overflow-x-auto pb-4 no-scrollbar" data-aos="fade-right">
            <?php 
            $highlights = ['HAPPY CLIENTS', 'INFLUENCER', 'NAIL ARTS', 'WORK', 'MAKEUP'];
            foreach($highlights as $h): ?>
            <div class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer group">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-full border-2 border-gray-700 p-1 group-hover:border-gold transition-colors">
                    <div class="w-full h-full rounded-full bg-zinc-800 flex items-center justify-center overflow-hidden">
                        <img src="Assets/icon.png" class="opacity-40 grayscale group-hover:grayscale-0 transition-all" alt="highlight">
                    </div>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-tighter text-gray-400 group-hover:text-white"><?php echo $h; ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="border-t border-gray-800 flex justify-center gap-12 mb-4">
            <div class="border-t border-white py-4 flex items-center gap-2 text-xs font-semibold tracking-widest uppercase cursor-pointer">
                <i class="fas fa-th"></i> POSTS
            </div>
            <div class="py-4 flex items-center gap-2 text-xs text-gray-500 font-semibold tracking-widest uppercase cursor-pointer hover:text-white transition-colors">
                <i class="fas fa-video"></i> REELS
            </div>
        </div>

        <div class="grid grid-cols-3 gap-1 md:gap-4" id="insta-post-container">
            <?php
            $result = $conn->query("SELECT * FROM instagram_posts ORDER BY id DESC");
            $posts = []; $i = 0;
            if($result) {
                while ($row = $result->fetch_assoc()) {
                    $posts[] = $row['embed_code']; ?>
                    <div class="instagram-grid-item cursor-pointer group" 
                         onclick="openModal(<?php echo $i; ?>)" 
                         onmouseenter="playReel(this)" 
                         onmouseleave="stopReel(this)"
                         data-aos="fade-up">
                        <div class="grid-preview flex items-center justify-center">
                            <div class="embed-inner pointer-events-none scale-[1.6]">
                                <?php echo $row['embed_code']; ?>
                            </div>
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center z-10">
                                <div class="text-white flex gap-6 font-bold text-lg">
                                    <span><i class="fas fa-heart"></i></span>
                                    <span><i class="fas fa-comment"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php $i++; } 
            } ?>
        </div>
    </main>

    <div id="modalBox" class="modal-backdrop">
        <button onclick="closeModal()" class="absolute top-5 right-5 text-white text-5xl hover:text-gold z-[10001] transition-colors">&times;</button>
        <button onclick="prevPost()" class="absolute left-4 text-white text-3xl p-4 hover:scale-125 transition-transform"><i class="fas fa-chevron-left"></i></button>
        <button onclick="nextPost()" class="absolute right-4 text-white text-3xl p-4 hover:scale-125 transition-transform"><i class="fas fa-chevron-right"></i></button>
        <div class="bg-black w-full max-w-[450px] max-h-[95vh] overflow-y-auto rounded-lg shadow-2xl border border-zinc-800">
            <div id="modalTarget" class="flex justify-center p-1"></div>
        </div>
    </div>

    <div id="postSource" class="hidden">
        <?php foreach ($posts as $idx => $code) { echo "<div id='post-content-$idx'>$code</div>"; } ?>
    </div>

    <script async src="//www.instagram.com/embed.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        
        let currentIndex = 0;
        const totalPosts = <?php echo count($posts); ?>;
        const modal = document.getElementById('modalBox');
        const target = document.getElementById('modalTarget');

        function openModal(index) {
            currentIndex = index;
            target.innerHTML = document.getElementById(`post-content-${index}`).innerHTML;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            if (window.instgrm) { window.instgrm.Embeds.process(); }
        }

        function closeModal() {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
            target.innerHTML = "";
        }

        // Logic to simulate playing Reels on Hover
        function playReel(el) {
            const iframe = el.querySelector('iframe');
            if (iframe) {
                // PostMessage to trigger play if supported by the embed
                iframe.contentWindow.postMessage(JSON.stringify({ event: 'command', func: 'playVideo' }), '*');
                el.querySelector('.embed-inner').style.transform = 'scale(1.7)';
            }
        }

        function stopReel(el) {
            const iframe = el.querySelector('iframe');
            if (iframe) {
                el.querySelector('.embed-inner').style.transform = 'scale(1.6)';
            }
        }

        function nextPost() { currentIndex = (currentIndex + 1) % totalPosts; openModal(currentIndex); }
        function prevPost() { currentIndex = (currentIndex - 1 + totalPosts) % totalPosts; openModal(currentIndex); }

        // Close on clicking backdrop
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>