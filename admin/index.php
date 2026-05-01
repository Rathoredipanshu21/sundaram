<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
include_once('../config/db.php');

// Tracking initial counts for real-time notifications
$initial_bookings = $conn->query("SELECT COUNT(*) as total FROM salon_bookings")->fetch_assoc()['total'];
$initial_queries = $conn->query("SELECT COUNT(*) as total FROM contact_inquiries")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Console | Sundaram Salon</title>
    <link rel="icon" type="image/png" href="../Assets/icon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #EBBB15;
            --graphite: #222222;
            --dark-bg: #0a0a0a;
            --sidebar-width: 280px;
            --sidebar-collapsed: 90px;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--dark-bg); color: #fff; overflow: hidden; }

        /* --- FULL GRADIENT SIDEBAR --- */
        .sidebar {
            background: linear-gradient(135deg, var(--graphite) 0%, #111111 50%, var(--graphite) 100%);
            height: 100vh;
            width: var(--sidebar-width);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 100;
            border-right: 1px solid rgba(235, 187, 21, 0.3);
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed { width: var(--sidebar-collapsed); }

        .logo-container {
            padding: 40px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(235, 187, 21, 0.1);
        }

        .big-logo { width: 85px; margin: 0 auto; filter: drop-shadow(0 0 15px rgba(235, 187, 21, 0.4)); transition: 0.4s; }
        .collapsed .big-logo { width: 45px; }

        /* --- COMPLETE SIDEBAR LIST --- */
        .sidebar-link {
            display: flex;
            align-items: center;
            height: 50px;
            margin: 5px 15px;
            padding: 0 20px;
            border-radius: 12px;
            color: rgba(255,255,255,0.6);
            font-weight: 600;
            font-size: 13px;
            transition: 0.3s;
            white-space: nowrap;
        }

        .sidebar-link i { min-width: 25px; font-size: 16px; margin-right: 15px; }
        
        .sidebar-link:hover, .sidebar-link.active {
            background: var(--gold);
            color: #000;
            box-shadow: 0 4px 15px rgba(235, 187, 21, 0.3);
        }

        .nav-label {
            font-size: 9px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.2);
            padding: 20px 30px 5px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .collapsed .nav-label, .collapsed .link-text { display: none; }

        .menu-toggle-btn {
            position: absolute; top: 25px; right: -15px; width: 32px; height: 32px;
            background: var(--gold); color: #000; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; cursor: pointer;
            z-index: 110; border: 3px solid var(--dark-bg); transition: 0.4s;
        }
        .collapsed .menu-toggle-btn { transform: rotate(180deg); }

        /* --- TOP BAR & ICONS --- */
        .top-nav {
            height: 80px; padding: 0 40px; display: flex; align-items: center;
            justify-content: space-between; background: rgba(0,0,0,0.6);
            backdrop-filter: blur(15px); border-bottom: 1px solid rgba(235, 187, 21, 0.1);
        }

        .action-icon {
            width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;
            border-radius: 10px; background: rgba(255,255,255,0.05); color: #fff;
            font-size: 16px; cursor: pointer; transition: 0.3s; position: relative;
        }
        .action-icon:hover { background: var(--gold); color: #000; }
        
        .noti-dot {
            position: absolute; top: -2px; right: -2px; width: 10px; height: 10px;
            background: #ef4444; border-radius: 50%; border: 2px solid var(--dark-bg);
            display: none;
        }

        iframe { width: 100%; height: 100%; border: none; background: #050505; }
    </style>
</head>
<body>

    <audio id="audio-booking" src="../Assets/notification.mp3" preload="auto"></audio>
    <audio id="audio-query" src="../Assets/notification2.mp3" preload="auto"></audio>

    <div class="flex h-screen">
        <aside id="sidebar" class="sidebar">
            <div class="menu-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-chevron-left"></i></div>
            
            <div class="logo-container">
                <img src="../Assets/logo.png" alt="Sundaram" class="big-logo">
                <div class="mt-4 link-text">
                    <h1 class="text-white font-black text-sm tracking-tighter">SUNDARAM</h1>
                    <span class="text-[#EBBB15] text-[8px] font-bold uppercase tracking-[0.4em]">ADMIN CONSOLE</span>
                </div>
            </div>

            <nav class="flex-1 pt-4 overflow-y-auto overflow-x-hidden no-scrollbar">
                <div class="nav-label">Analytics</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fa-solid fa-chart-pie"></i> <span class="link-text">Dashboard</span>
                </a>

                <div class="nav-label">Web Content</div>
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images"></i> <span class="link-text">Hero Banners</span>
                </a>
                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-scissors"></i> <span class="link-text">Salon Services</span>
                </a>
                <a href="manage_instagram.php" class="sidebar-link" target="content-frame">
                    <i class="fa-brands fa-instagram"></i> <span class="link-text">Instagram Feed</span>
                </a>
                <!-- <a href="manage_reels.php" class="sidebar-link" target="content-frame">
                    <i class="fa-brands fa-instagram"></i> <span class="link-text">Manage Reels</span>
                </a> -->
                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-camera-retro"></i> <span class="link-text">Work Gallery</span>
                </a>

                <div class="nav-label">Customers</div>
                <a href="manage_booking.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-calendar-check"></i> <span class="link-text">Salon Bookings</span>
                </a>
                <a href="manage_bridal_booking.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-calendar-check"></i> <span class="link-text">Bridal Bookings</span>
                </a>
                <a href="view_inquiries.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-envelope-open-text"></i> <span class="link-text">Contact Inquiries</span>
                </a>

                <div class="nav-label">System</div>
                <a href="change-password.php" class="sidebar-link text-400 mb-10">
                    <i class="fa-solid fa-lock"></i> <span class="link-text">Change Password</span>
                </a>
                <a href="logout.php" class="sidebar-link text-red-400 mb-10">
                    <i class="fa-solid fa-power-off"></i> <span class="link-text">Sign Out</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 flex flex-col">
            <header class="top-nav">
                <div class="flex items-center gap-6">
                    <h2 id="view-title" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Dashboard Console</h2>
                </div>

                <div class="flex items-center gap-4">
                    <div class="action-icon" onclick="resetNoti()">
                        <i class="fa-solid fa-bell"></i>
                        <div id="noti-dot" class="noti-dot"></div>
                    </div>
                    <div class="action-icon">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <a href="../index.php" target="_blank" class="bg-white/5 border border-white/10 px-6 py-2.5 rounded-full text-[9px] font-black uppercase tracking-widest hover:bg-[#EBBB15] hover:text-black transition-all">
                        Live Preview <i class="fa-solid fa-external-link ml-1"></i>
                    </a>
                </div>
            </header>

            <div class="flex-1">
                <iframe id="content-frame" name="content-frame" src="dashboard.php"></iframe>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentBookings = <?php echo $initial_bookings; ?>;
        let currentQueries = <?php echo $initial_queries; ?>;

        function toggleSidebar() { document.getElementById('sidebar').classList.toggle('collapsed'); }

        $('.sidebar-link').click(function() {
            $('.sidebar-link').removeClass('active');
            $(this).addClass('active');
            $('#view-title').text($(this).find('.link-text').text() + " Console");
        });

        function resetNoti() { $('#noti-dot').fadeOut(); }

        // AJAX Poller for real-time notifications
        function checkNewEntries() {
            $.ajax({
                url: 'check_notifications.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.bookings > currentBookings) {
                        document.getElementById('audio-booking').play();
                        $('#noti-dot').fadeIn();
                        currentBookings = data.bookings;
                    }
                    if (data.queries > currentQueries) {
                        document.getElementById('audio-query').play();
                        $('#noti-dot').fadeIn();
                        currentQueries = data.queries;
                    }
                }
            });
        }
        setInterval(checkNewEntries, 10000);
    </script>
</body>
</html>