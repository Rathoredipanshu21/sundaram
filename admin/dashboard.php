<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}

include_once('../config/db.php');

/** FETCH LIVE DATA FROM DB **/
$serv_count = $conn->query("SELECT COUNT(*) as total FROM salon_services")->fetch_assoc()['total'];
$gall_count = $conn->query("SELECT COUNT(*) as total FROM gallery")->fetch_assoc()['total'];
$booking_count = $conn->query("SELECT COUNT(*) as total FROM salon_bookings")->fetch_assoc()['total'];
$query_count = $conn->query("SELECT COUNT(*) as total FROM contact_inquiries")->fetch_assoc()['total'];

/** ANALYTICS: BOOKING TRENDS **/
$months = [];
$booking_values = [];
$chart_query = "SELECT DATE_FORMAT(created_at, '%b') as m_name, COUNT(*) as total 
                FROM salon_bookings 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY m_name ORDER BY created_at ASC";
$chart_res = $conn->query($chart_query);
while($row = $chart_res->fetch_assoc()){
    $months[] = $row['m_name'];
    $booking_values[] = $row['total'];
}

/** ANALYTICS: SERVICE DISTRIBUTION (For Bar Chart) **/
$service_labels = [];
$service_counts = [];
$serv_dist = $conn->query("SELECT service_name, (SELECT COUNT(*) FROM salon_bookings WHERE service_id = salon_services.id) as b_count FROM salon_services LIMIT 5");
while($s_row = $serv_dist->fetch_assoc()){
    $service_labels[] = $s_row['service_name'];
    $service_counts[] = $s_row['b_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Analytics | Sundaram Salon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --peach: #FFEBE8;
            --gold: #EBBB15;
            --dark-accent: #222222;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #080808; 
            color: #fff; 
            padding: 30px; 
            background-image: radial-gradient(circle at top right, rgba(255, 235, 232, 0.05), transparent);
        }
        .luxury-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.01));
            border: 1px solid rgba(255, 235, 232, 0.1);
            border-radius: 30px;
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .luxury-card:hover {
            border-color: var(--peach);
            box-shadow: 0 20px 40px rgba(255, 235, 232, 0.05);
            transform: translateY(-10px);
        }
        .stat-circle {
            width: 60px; height: 60px;
            background: var(--dark-accent);
            border: 1px solid var(--peach);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--peach);
            font-size: 22px;
            box-shadow: 0 0 15px rgba(255, 235, 232, 0.2);
        }
        .badge-peach {
            background: var(--peach);
            color: var(--dark-accent);
            font-size: 10px; font-weight: 800;
            padding: 4px 12px; border-radius: 50px;
            text-transform: uppercase;
        }
        canvas { filter: drop-shadow(0 10px 10px rgba(0,0,0,0.5)); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: var(--peach); border-radius: 10px; }
    </style>
</head>
<body>

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 border-b border-white/5 pb-8">
            <div>
                <span class="badge-peach mb-3 inline-block">Intelligence Unit</span>
                <h1 class="text-4xl font-black tracking-tighter">SUNDARAM <span class="text-[#FFEBE8]">STUDIO</span></h1>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-[0.4em] mt-2">Luxury Salon Management Console</p>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Server Status</p>
                <div class="flex items-center gap-2 justify-end">
                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                    <span class="text-sm font-mono text-[#FFEBE8] uppercase"><?php echo date('l, d M Y'); ?></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <div class="luxury-card p-8">
                <div class="flex justify-between items-start mb-8">
                    <div class="stat-circle"><i class="fa-solid fa-calendar-check"></i></div>
                    <i class="fa-solid fa-arrow-trend-up text-green-400"></i>
                </div>
                <h3 class="text-4xl font-black mb-1"><?php echo $booking_count; ?></h3>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Total Appointments</p>
            </div>

            <div class="luxury-card p-8">
                <div class="flex justify-between items-start mb-8">
                    <div class="stat-circle"><i class="fa-solid fa-wand-sparkles"></i></div>
                    <i class="fa-solid fa-ellipsis text-gray-600"></i>
                </div>
                <h3 class="text-4xl font-black mb-1"><?php echo $serv_count; ?></h3>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Service Catalog</p>
            </div>

            <div class="luxury-card p-8">
                <div class="flex justify-between items-start mb-8">
                    <div class="stat-circle"><i class="fa-solid fa-images"></i></div>
                    <i class="fa-solid fa-camera text-[#FFEBE8]/50"></i>
                </div>
                <h3 class="text-4xl font-black mb-1"><?php echo $gall_count; ?></h3>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Portfolio Assets</p>
            </div>

            <div class="luxury-card p-8">
                <div class="flex justify-between items-start mb-8">
                    <div class="stat-circle"><i class="fa-solid fa-comment-dots"></i></div>
                    <span class="animate-ping absolute h-2 w-2 rounded-full bg-[#FFEBE8] opacity-75"></span>
                </div>
                <h3 class="text-4xl font-black mb-1"><?php echo $query_count; ?></h3>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Unread Enquiries</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="luxury-card p-10">
                <div class="flex justify-between items-center mb-10">
                    <h4 class="text-xs font-black uppercase tracking-widest text-gray-400">Booking Velocity (6 Months)</h4>
                    <i class="fa-solid fa-chart-line text-[#FFEBE8]"></i>
                </div>
                <canvas id="lineChart" height="180"></canvas>
            </div>

            <div class="luxury-card p-10">
                <div class="flex justify-between items-center mb-10">
                    <h4 class="text-xs font-black uppercase tracking-widest text-gray-400">Top Service Distribution</h4>
                    <i class="fa-solid fa-chart-bar text-[#EBBB15]"></i>
                </div>
                <canvas id="barChart" height="180"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="luxury-card lg:col-span-2 p-10 overflow-x-auto">
                <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-8">Recent Activity Log</h4>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] uppercase text-gray-600 border-b border-white/5">
                            <th class="pb-4">Name</th>
                            <th class="pb-4">Service Required</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        <?php
                        $recent_b = $conn->query("SELECT customer_name, service_id, status, created_at FROM salon_bookings ORDER BY id DESC LIMIT 5");
                        while($rb = $recent_b->fetch_assoc()):
                        ?>
                        <tr class="border-b border-white/5 hover:bg-white/5 transition">
                            <td class="py-4 font-bold"><?php echo $rb['customer_name']; ?></td>
                            <td class="py-4 text-gray-500">ID: #<?php echo $rb['service_id']; ?></td>
                            <td class="py-4">
                                <span class="px-2 py-1 rounded bg-green-500/10 text-green-500 text-[9px] uppercase font-bold"><?php echo $rb['status']; ?></span>
                            </td>
                            <td class="py-4 text-right text-gray-500"><?php echo date('d M', strtotime($rb['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="luxury-card p-10">
                <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-8">Urgent Queries</h4>
                <div class="space-y-8">
                    <?php
                    $queries = $conn->query("SELECT name, subject FROM contact_inquiries ORDER BY id DESC LIMIT 3");
                    while($q = $queries->fetch_assoc()):
                    ?>
                    <div class="relative pl-6 border-l border-[#FFEBE8]/20">
                        <div class="absolute -left-1 top-0 w-2 h-2 bg-[#FFEBE8] rounded-full"></div>
                        <p class="text-[11px] font-black text-[#FFEBE8]"><?php echo strtoupper($q['name']); ?></p>
                        <p class="text-[10px] text-gray-500 leading-relaxed mt-1"><?php echo $q['subject']; ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
                <button class="w-full mt-10 py-3 rounded-full border border-[#FFEBE8]/30 text-[10px] font-black uppercase tracking-widest hover:bg-[#FFEBE8] hover:text-black transition">Full Inquiry Manager</button>
            </div>
        </div>
    </div>

    <script>
        // Line Chart Config
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    data: <?php echo json_encode($booking_values); ?>,
                    borderColor: '#FFEBE8',
                    borderWidth: 4,
                    pointRadius: 6,
                    pointBackgroundColor: '#000',
                    pointBorderColor: '#FFEBE8',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(255, 235, 232, 0.05)'
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#444', font: { size: 10, weight: 'bold' } } },
                    y: { grid: { color: 'rgba(255,255,255,0.03)' }, ticks: { display: false } }
                }
            }
        });

        // Bar Chart Config
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($service_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($service_counts); ?>,
                    backgroundColor: '#EBBB15',
                    borderRadius: 10,
                    barThickness: 20
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#444', font: { size: 9, weight: 'bold' } } },
                    y: { grid: { display: false }, ticks: { display: false } }
                }
            }
        });
    </script>
</body>
</html>