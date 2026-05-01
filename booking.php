<?php 
include('config/db.php'); 
include('navbar.php'); 

$services = $conn->query("SELECT id, service_name, price FROM salon_services");
$success_msg = "";

if(isset($_POST['confirm_booking'])) {
    $bid = "SUN" . strtoupper(substr(md5(time()), 0, 6));
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $sid = $_POST['service_id'];
    $date = $_POST['selected_date'];
    $time = $_POST['selected_time'];

    $sql = "INSERT INTO salon_bookings (booking_id, customer_name, customer_phone, customer_address, service_id, booking_date, booking_time, status) 
            VALUES ('$bid', '$name', '$phone', '$address', '$sid', '$date', '$time', 'Confirmed')";
    
    if($conn->query($sql)) { $success_msg = $bid; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Slot | Rlaunch Salon Jaipur</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --rl-red: #E32619;
            --rl-plum: #5C3749;
            --rl-peach: #FFEBE8;
            --rl-beige: #F8F3F1;
            --rl-white: #ffffff;
            --rl-text: #2c2c2c;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--rl-beige); overflow-x: hidden; }

        .rl-booking-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&q=80&w=1920') center/cover fixed;
            display: flex; align-items: center; justify-content: center; text-align: center; color: white;
        }
        .rl-booking-hero h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 7vw, 4.5rem); letter-spacing: 5px; text-transform: uppercase; }

        .rl-booking-container { padding: 80px 10%; display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; }

        .rl-booking-info h2 { font-family: 'Marcellus', serif; font-size: 2.8rem; color: var(--rl-plum); margin-bottom: 20px; }
        .rl-booking-info p { font-size: 1.1rem; line-height: 1.8; color: #555; margin-bottom: 30px; }
        .rl-feature-list { list-style: none; }
        .rl-feature-list li { margin-bottom: 20px; display: flex; align-items: center; gap: 15px; font-weight: 500; font-size: 1rem; }
        .rl-feature-list i { background: var(--rl-red); color: white; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 0.9rem; }

        .rl-booking-card { background: white; padding: 45px; border-radius: 25px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border-top: 5px solid var(--rl-red); }
        .rl-form-title { font-family: 'Marcellus', serif; font-size: 1.8rem; margin-bottom: 25px; text-align: center; color: var(--rl-plum); }

        .rl-input-group { margin-bottom: 20px; }
        .rl-input-group label { display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 8px; color: var(--rl-plum); }
        .rl-field { width: 100%; padding: 12px 15px; border: 1px solid #eee; border-radius: 10px; background: #fdfdfd; outline: none; transition: 0.3s; }
        .rl-field:focus { border-color: var(--rl-red); background: #fff; box-shadow: 0 0 10px rgba(227, 38, 25, 0.05); }

        .rl-slot-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px; margin-top: 15px; }
        .rl-slot { padding: 12px 5px; border-radius: 8px; text-align: center; cursor: pointer; font-size: 0.75rem; font-weight: 700; border: 1px solid #eee; transition: 0.3s; }
        .rl-slot.available { background: #fff; color: #2ecc71; border-color: #2ecc71; }
        .rl-slot.available:hover { background: #2ecc71; color: white; }
        .rl-slot.booked { background: #fdf2f2; color: #e74c3c; border-color: #fadbd8; cursor: not-allowed; opacity: 0.6; }
        .rl-slot.selected { background: var(--rl-plum) !important; color: #fff !important; border-color: var(--rl-plum); transform: scale(1.05); }

        .rl-submit-btn { width: 100%; padding: 16px; background: var(--rl-red); color: white; border: none; border-radius: 50px; font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 30px; transition: 0.3s; letter-spacing: 1px; }
        .rl-submit-btn:hover { background: var(--rl-plum); transform: translateY(-3px); }

        #rl-leaf-wrap { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1001; }
        .rl-leaf { position: absolute; background: var(--rl-red); opacity: 0.3; border-radius: 0 100% 0 100%; }

        @media (max-width: 992px) {
            .rl-booking-container { grid-template-columns: 1fr; padding: 60px 5%; }
        }
    </style>
</head>
<body>

    <div id="rl-leaf-wrap"></div>

    <section class="rl-booking-hero">
        <div data-aos="zoom-out" data-aos-duration="1500">
            <p style="letter-spacing: 5px; color: var(--rl-peach); margin-bottom: 15px;">SECURE YOUR TRANSFORMATION</p>
            <h1>Book Your <span>Slot Now</span></h1>
        </div>
    </section>

    <section class="rl-booking-container">
        
        <div class="rl-booking-info" data-aos="fade-right">
            <h2>Leave the Queue, <br> <span style="color: var(--rl-red);">Book Instantly</span></h2>
            <p>Don't wait for hours. Reserve your preferred stylist and time-slot in just a few clicks. Our real-time booking system ensures you get priority service.</p>
            
            <ul class="rl-feature-list">
                <li><i class="fas fa-bolt"></i> Real-time Slot Availability</li>
                <li><i class="fas fa-user-shield"></i> Priority Entry - No Waiting</li>
                <li><i class="fas fa-clock"></i> 30-Min Specialized Intervals</li>
            </ul>
        </div>

        <div class="rl-booking-card" data-aos="fade-left">
            <?php if($success_msg): ?>
                <div style="text-align:center; padding: 30px 0;">
                    <i class="fas fa-check-circle" style="font-size: 5rem; color: #2ecc71;"></i>
                    <h2 style="font-family:'Marcellus'; margin-top:20px;">Booking Confirmed!</h2>
                    <p>Your ID: <b style="color:var(--rl-red);">#<?= $success_msg ?></b></p>
                    <button onclick="window.location.href='booking.php'" class="rl-submit-btn" style="width:220px;">New Appointment</button>
                </div>
            <?php else: ?>
                <h3 class="rl-form-title">Reservation Form</h3>
                <form method="POST" id="bookingForm">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="rl-input-group">
                            <label>Pick Date</label>
                            <input type="date" name="selected_date" id="booking_date" class="rl-field" required min="<?= date('Y-m-d') ?>" onchange="fetchSlots(this.value)">
                        </div>
                        <div class="rl-input-group">
                            <label>Service Type</label>
                            <select name="service_id" class="rl-field" required>
                                <option value="">Select Service</option>
                                <?php while($s = $services->fetch_assoc()): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['service_name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div id="slot-container">
                        <label style="font-weight: 600; font-size: 0.85rem; color: var(--rl-plum);"><i class="far fa-clock"></i> Select Available Time</label>
                        <div class="rl-slot-grid" id="slots-display">
                            <p style="grid-column: 1/-1; text-align: center; color: #bbb; font-size: 0.8rem; padding: 20px;">Choose a date to view slots...</p>
                        </div>
                    </div>

                    <input type="hidden" name="selected_time" id="final_time_input" required>

                    <div id="personal-info" style="display:none; margin-top: 30px;" data-aos="fade-up">
                        <div class="rl-input-group">
                            <label>Your Name</label>
                            <input type="text" name="name" class="rl-field" placeholder="Full Name" required>
                        </div>
                        <div class="rl-input-group">
                            <label>Contact Number</label>
                            <input type="text" name="phone" class="rl-field" placeholder="Mobile Number" required>
                        </div>
                        <div class="rl-input-group">
                            <label>Notes / Address</label>
                            <textarea name="address" class="rl-field" placeholder="Optional notes" style="height: 60px; resize: none;"></textarea>
                        </div>
                        <button type="submit" name="confirm_booking" class="rl-submit-btn">CONFIRM MY SLOT</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        
        function fetchSlots(date) {
            const display = document.getElementById('slots-display');
            const personalInfo = document.getElementById('personal-info');
            
            // Reset UI
            display.innerHTML = '<p style="grid-column:1/-1; text-align:center; color: var(--rl-red);">Searching for openings...</p>';
            personalInfo.style.display = 'none';
            document.getElementById('final_time_input').value = "";

            fetch(`get_slots.php?date=${date}`)
                .then(res => res.json())
                .then(data => {
                    display.innerHTML = "";
                    if(data.length === 0) {
                        display.innerHTML = '<p style="grid-column:1/-1; text-align:center;">No slots available for this day.</p>';
                        return;
                    }
                    data.forEach(slot => {
                        const div = document.createElement('div');
                        div.className = `rl-slot ${slot.status}`;
                        div.innerText = slot.display; // Show 10:00 AM
                        
                        if(slot.status === 'available') {
                            div.onclick = () => {
                                document.querySelectorAll('.rl-slot').forEach(s => s.classList.remove('selected'));
                                div.classList.add('selected');
                                document.getElementById('final_time_input').value = slot.time; // Store 10:00
                                personalInfo.style.display = 'block';
                            };
                        }
                        display.appendChild(div);
                    });
                })
                .catch(err => {
                    display.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:red;">Error loading slots. Please check get_slots.php</p>';
                });
        }

        // Particle effect
        setInterval(() => {
            const wrap = document.getElementById('rl-leaf-wrap');
            const leaf = document.createElement('div');
            leaf.classList.add('rl-leaf');
            leaf.style.width = leaf.style.height = (Math.random() * 10 + 8) + 'px';
            leaf.style.left = Math.random() * 100 + 'vw';
            leaf.style.top = '-20px';
            wrap.appendChild(leaf);
            leaf.animate([{top: '-20px', transform: 'rotate(0deg)'}, {top: '110vh', transform: 'rotate(360deg)'}], {duration: 7000});
            setTimeout(() => leaf.remove(), 7000);
        }, 1000);
    </script>
</body>
</html>
<?php include('footer.php'); ?>