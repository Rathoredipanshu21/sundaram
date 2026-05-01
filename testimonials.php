<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials | Sundaram Salon Jaipur</title>
    <meta name="description" content="What our luxury clients say about Sundaram Salon in Vaishali Nagar, Jaipur.">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        #testimonial-page-wrapper {
            --insta-gold: #EBBC14;
            --insta-dark: #222222;
            background-color: #000;
            color: #fff;
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        #testimonial-page-wrapper .accent-gold { color: var(--insta-gold); }
        #testimonial-page-wrapper .bg-gold { background-color: var(--insta-gold); }
        #testimonial-page-wrapper .border-gold { border-color: var(--insta-gold); }

        /* Review Card Styling */
        #testimonial-page-wrapper .review-card {
            background: var(--insta-dark);
            border: 1px solid #333;
            border-radius: 12px;
            transition: all 0.3s ease;
            height: 100%;
        }

        #testimonial-page-wrapper .review-card:hover {
            border-color: var(--insta-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(235, 188, 20, 0.1);
        }

        #testimonial-page-wrapper .google-btn {
            background-color: var(--insta-gold);
            color: #000;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        #testimonial-page-wrapper .google-btn:hover {
            opacity: 0.9;
            transform: scale(1.05);
        }

        #testimonial-page-wrapper .outline-btn {
            border: 2px solid var(--insta-gold);
            color: var(--insta-gold);
            font-weight: bold;
            transition: all 0.3s ease;
        }

        #testimonial-page-wrapper .outline-btn:hover {
            background: var(--insta-gold);
            color: #000;
        }
    </style>
</head>
<body id="testimonial-page-wrapper">

    <header class="py-16 px-4 text-center" data-aos="fade-down">
        <div class="mb-4">
            <span class="bg-gold text-black px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">Client Love</span>
        </div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4 uppercase tracking-tighter">What Our <span class="accent-gold">Clients Say</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Join hundreds of happy clients who have experienced the luxury of Sundaram Salon & Academy in Vaishali Nagar, Jaipur.</p>
        
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="https://www.google.com/search?q=sundaram+salon+jaipur#lrd=0x396db519ba89e74f:0xbc63e72528a21ffd,1" 
               target="_blank" class="google-btn px-8 py-3 rounded-full flex items-center gap-2">
                <i class="fab fa-google"></i> View All Reviews
            </a>
            <a href="https://search.google.com/local/writereview?placeid=ChIJv-eJuhebDa8Rf9-iKCXnY7w" 
               target="_blank" class="outline-btn px-8 py-3 rounded-full flex items-center gap-2">
                <i class="fas fa-pen-nib"></i> Write A Review
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 pb-24">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="review-card p-8" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700 flex items-center justify-center font-bold text-xl">B</div>
                    <div>
                        <h4 class="font-bold">Barkha Nag</h4>
                        <div class="accent-gold text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 italic">"I came here for the hair spa and hair colour. Amazing results and attention to detail!"</p>
                <div class="mt-6 flex items-center gap-2 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <i class="fab fa-google"></i> Verified Google Review
                </div>
            </div>

            <div class="review-card p-8" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700 flex items-center justify-center font-bold text-xl">K</div>
                    <div>
                        <h4 class="font-bold">Kartik Thakur</h4>
                        <div class="accent-gold text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 italic">"One of the best salon in jaipur, the staff is truly dedicated towards their work."</p>
                <div class="mt-6 flex items-center gap-2 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <i class="fab fa-google"></i> Verified Google Review
                </div>
            </div>

            <div class="review-card p-8" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700 flex items-center justify-center font-bold text-xl">M</div>
                    <div>
                        <h4 class="font-bold">Mahesh Sharma</h4>
                        <div class="accent-gold text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 italic">"This salon is very luxury. The stylists are very down to earth and maintain perfect cleanliness."</p>
                <div class="mt-6 flex items-center gap-2 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <i class="fab fa-google"></i> Verified Google Review
                </div>
            </div>

            <div class="review-card p-8" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700 flex items-center justify-center font-bold text-xl">K</div>
                    <div>
                        <h4 class="font-bold">Kanika Bhati</h4>
                        <div class="accent-gold text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 italic">"Sundaram Salon is my new favourite. The atmosphere is wonderful and results are stunning."</p>
                <div class="mt-6 flex items-center gap-2 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <i class="fab fa-google"></i> Verified Google Review
                </div>
            </div>

            <div class="review-card p-8" data-aos="fade-up" data-aos-delay="500">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700 flex items-center justify-center font-bold text-xl">S</div>
                    <div>
                        <h4 class="font-bold">Suman Singh</h4>
                        <div class="accent-gold text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 italic">"Best hair service in Vaishali Nagar. Highly professional staff and great environment."</p>
                <div class="mt-6 flex items-center gap-2 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <i class="fab fa-google"></i> Verified Google Review
                </div>
            </div>

            <div class="review-card p-8" data-aos="fade-up" data-aos-delay="600">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700 flex items-center justify-center font-bold text-xl">R</div>
                    <div>
                        <h4 class="font-bold">Rahul Verma</h4>
                        <div class="accent-gold text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 italic">"Luxurious experience at reasonable prices. The team here really understands unique hair needs."</p>
                <div class="mt-6 flex items-center gap-2 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <i class="fab fa-google"></i> Verified Google Review
                </div>
            </div>

        </div>

        <footer class="mt-24 text-center" data-aos="zoom-in">
            <div class="inline-flex items-center gap-2 border-b border-gray-800 pb-2 mb-4">
                <i class="fas fa-map-marker-alt accent-gold"></i>
                <span class="text-sm font-bold tracking-widest">VAISHALI NAGAR, JAIPUR</span>
            </div>
            <p class="text-gray-500 text-xs">Sundaram Salon & Academy - Top Tier Grooming & Beauty Services</p>
        </footer>
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>