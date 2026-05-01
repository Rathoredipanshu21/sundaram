<?php 
include('config/db.php'); 
include('navbar.php'); 

$success_id = "";
if(isset($_POST['submit_bridal'])) {
    $inq_id = "BRD" . strtoupper(substr(md5(time()), 0, 6));
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $event_date = $_POST['event_date'];
    $loc_type = $_POST['location_type'];
    $loc_address = isset($_POST['location_address']) ? mysqli_real_escape_string($conn, $_POST['location_address']) : "";
    $book_type = $_POST['booking_type'];
    $bridesmaids = !empty($_POST['bridesmaids']) ? $_POST['bridesmaids'] : 0;
    
    // Path handling: Ensuring the folder exists in the correct directory
    $target_dir = "uploads/bridal_suggestion/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $uploaded_images = [];
    // Check if files were actually uploaded
    if(!empty($_FILES['ref_images']['name'][0])){
        foreach($_FILES['ref_images']['tmp_name'] as $key => $tmp_name){
            if($_FILES['ref_images']['error'][$key] == 0) {
                $original_name = basename($_FILES['ref_images']['name'][$key]);
                $file_extension = pathinfo($original_name, PATHINFO_EXTENSION);
                $file_name = time() . "_" . $key . "." . $file_extension;
                $target_file = $target_dir . $file_name;

                if(move_uploaded_file($tmp_name, $target_file)){
                    $uploaded_images[] = $file_name;
                }
            }
        }
    }
    $images_json = mysqli_real_escape_string($conn, json_encode($uploaded_images));

    $sql = "INSERT INTO bridal_bookings (inquiry_id, customer_name, customer_phone, event_date, location_type, location_address, booking_type, bridesmaids_count, style_references, status) 
            VALUES ('$inq_id', '$name', '$phone', '$event_date', '$loc_type', '$loc_address', '$book_type', '$bridesmaids', '$images_json', 'Inquiry')";
    
    if($conn->query($sql)) { $success_id = $inq_id; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Bridal Suite | Rlaunch Salon</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --gold: #ECB52C; --royal-dark: #0f0f0f; --bg-grey: #161616; --glass: rgba(255, 255, 255, 0.03); }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--royal-dark); color: #fff; overflow-x: hidden; }

        /* --- LOADER --- */
        #loader { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center; flex-direction: column; }
        .spinner { width: 50px; height: 50px; border: 3px solid var(--glass); border-top-color: var(--gold); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* --- HERO --- */
        .hero { height: 60vh; background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)), url('Assets/bm.jpg') center/cover fixed; display: flex; align-items: center; justify-content: center; text-align: center; }
        .hero h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 8vw, 5rem); color: var(--gold); text-transform: uppercase; letter-spacing: 8px; }

        /* --- MAIN SPLIT SECTION --- */
        .split-section { padding: 60px 8%; display: flex; flex-direction: row-reverse; gap: 50px; align-items: flex-start; }
        
        .form-wrap { flex: 1.4; width: 100%; }
        .contact-info { flex: 1; width: 100%; position: sticky; top: 100px; }

        /* --- LUXURY BRIDAL FORM --- */
        .bridal-card { background: var(--bg-grey); padding: 40px; border-radius: 20px; border: 1px solid rgba(236, 181, 44, 0.15); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .bridal-card h3 { font-family: 'Marcellus'; color: var(--gold); font-size: 2.2rem; margin-bottom: 30px; display: flex; align-items: center; gap: 15px; }
        .bridal-card h3::after { content: ''; flex: 1; height: 1px; background: linear-gradient(to right, var(--gold), transparent); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .input-group label { display: block; color: var(--gold); font-size: 0.8rem; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
        .field { width: 100%; padding: 14px; background: #000; border: 1px solid #333; border-radius: 8px; color: #fff; outline: none; transition: 0.3s; }
        .field:focus { border-color: var(--gold); background: #050505; }
        
        #address_box { display: none; grid-column: 1 / -1; }

        .submit-btn { width: 100%; padding: 20px; background: var(--gold); color: #000; border: none; border-radius: 10px; font-weight: 800; cursor: pointer; margin-top: 20px; transition: 0.4s; text-transform: uppercase; letter-spacing: 2px; }
        .submit-btn:hover { background: #fff; letter-spacing: 4px; box-shadow: 0 0 30px rgba(236, 181, 44, 0.2); }

        /* --- CONTACT INFO & MAP --- */
        .contact-info h2 { font-family: 'Marcellus'; font-size: 2.2rem; color: var(--gold); margin-bottom: 25px; }
        .contact-item { display: flex; gap: 15px; margin-bottom: 20px; }
        .contact-item i { color: var(--gold); font-size: 1.2rem; margin-top: 4px; }
        .contact-item p { color: #aaa; font-size: 0.95rem; line-height: 1.6; }
        
        .social-links { margin: 25px 0; display: flex; gap: 12px; }
        .social-links a { width: 40px; height: 40px; background: var(--glass); display: flex; align-items: center; justify-content: center; border-radius: 8px; color: var(--gold); border: 1px solid #333; transition: 0.3s; }
        .social-links a:hover { border-color: var(--gold); transform: translateY(-5px); background: #000; }

        .map-wrap { border-radius: 15px; overflow: hidden; border: 1px solid #333; height: 320px; width: 100%; }
        .map-wrap iframe { width: 100% !important; height: 100% !important; filter: grayscale(1) invert(0.9); }

        /* --- GALLERY --- */
        .gallery-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; padding: 0 8% 80px; }
        .gallery-item { aspect-ratio: 1/1; overflow: hidden; border-radius: 12px; cursor: pointer; border: 1px solid #222; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
        .gallery-item:hover img { transform: scale(1.1); filter: brightness(0.6); }

        /* --- LIGHTBOX --- */
        .lightbox { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 10001; justify-content: center; align-items: center; cursor: zoom-out; }
        .lightbox img { max-width: 90%; max-height: 85vh; border-radius: 5px; border: 2px solid var(--gold); }

        /* --- MOBILE RESPONSIVENESS --- */
        @media (max-width: 1024px) {
            .split-section { flex-direction: column; padding: 40px 5%; }
            .form-row { grid-template-columns: 1fr; }
            .gallery-grid { grid-template-columns: repeat(3, 1fr); }
            .contact-info { position: static; }
        }
        @media (max-width: 600px) {
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
            .hero h1 { letter-spacing: 4px; }
        }
    </style>
</head>
<body>

<div id="loader"><div class="spinner"></div><p style="margin-top:15px; color:var(--gold); font-size: 0.8rem;">RESERVING YOUR DATE...</p></div>

<section class="hero">
    <div data-aos="zoom-in">
        <p style="letter-spacing: 5px; color: #777; margin-bottom: 10px;">ROYAL TOUCH FOR YOUR BIG DAY</p>
        <h1>Bridal Suite</h1>
    </div>
</section>

<section class="split-section">
    <div class="form-wrap" id="book" data-aos="fade-left">
        <div class="bridal-card">
            <?php if($success_id): ?>
                <div style="text-align:center; padding: 30px 0;">
                    <i class="fas fa-gem" style="font-size: 4rem; color: var(--gold); margin-bottom: 20px;"></i>
                    <h2 style="font-family:'Marcellus'; margin-bottom: 10px;">Inquiry Sent, Queen!</h2>
                    <p style="color:#777;">Your Inquiry ID: <b style="color:var(--gold);">#<?= $success_id ?></b></p>
                    <button onclick="window.location.href='bridal_booking.php'" class="submit-btn" style="max-width:260px;">MAKE ANOTHER INQUIRY</button>
                </div>
            <?php else: ?>
                <h3><i class="fas fa-crown"></i> Reservation</h3>
                <form method="POST" enctype="multipart/form-data" onsubmit="document.getElementById('loader').style.display='flex'">
                    <div class="form-row">
                        <div class="input-group"><label>Full Name</label><input type="text" name="name" class="field" required placeholder="Ex: Aditi Singh"></div>
                        <div class="input-group"><label>Phone Number</label><input type="text" name="phone" class="field" required placeholder="+91 ..."></div>
                    </div>
                    <div class="form-row">
                        <div class="input-group"><label>Event Date</label><input type="date" name="event_date" class="field" required min="<?= date('Y-m-d') ?>"></div>
                        <div class="input-group">
                            <label>Location Type</label>
                            <select name="location_type" id="loc_type" class="field" onchange="checkLocation(this.value)">
                                <option value="At-Salon">At-Salon (Premium Studio)</option>
                                <option value="On-Location">On-Location (Destination/Home)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group" id="address_box">
                        <label>Venue Address</label>
                        <textarea name="location_address" class="field" rows="3" placeholder="Please provide the full venue details..."></textarea>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label>Booking Duration</label>
                            <select name="booking_type" class="field">
                                <option>Slot Block (4-Hour)</option>
                                <option>Full Day Coverage</option>
                            </select>
                        </div>
                        <div class="input-group"><label>Guest Count (Optional)</label><input type="number" name="bridesmaids" class="field" placeholder="0"></div>
                    </div>
                    
                    <div class="input-group" style="margin-top:10px;">
                        <label><i class="fas fa-images"></i> Style References (Optional)</label>
                        <input type="file" name="ref_images[]" class="field" multiple accept="image/*">
                    </div>
                    
                    <button type="submit" name="submit_bridal" class="submit-btn">SEND ROYAL INQUIRY</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="contact-info" data-aos="fade-right">
        <h2>Reach Us Directly</h2>
        <div class="contact-item">
            <i class="fas fa-map-marked-alt"></i>
            <p>1st Floor, Yaspal Skyrise, Amrapali Marg, beside Tamanna tower, Nemi Nagar Extension, Vaishali Nagar, Jaipur, 302021</p>
        </div>
        <div class="contact-item">
            <i class="fas fa-phone-volume"></i>
            <p>+91 98765 43210<br>+91 0141 234567</p>
        </div>
        <div class="contact-item">
            <i class="fas fa-envelope-open-text"></i>
            <p>bridal@rlaunchsalon.com<br>support@rlaunch.in</p>
        </div>

        <div class="social-links">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-whatsapp"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>

        <div class="map-wrap">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.734790076329!2d75.74100657530663!3d26.911894959419163!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db37b250f2f0f%3A0x95941959f959f959!2sVaishali%20Nagar%2C%20Jaipur%2C%20Rajasthan!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<h2 style="text-align: center; font-family: 'Marcellus'; font-size: 2.5rem; color: var(--gold); margin-bottom: 40px;" data-aos="fade-up">Bridal Masterpieces</h2>
<section class="gallery-grid">
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm.jpg" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm2.avif" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm3.jpg" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm4.jpg" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm5.jpg" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm6.webp" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/bm7.webp" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/s65.png" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/s7.png" onclick="openLightbox(this.src)"></div>
    <div class="gallery-item" data-aos="zoom-in"><img src="Assets/s10.png" onclick="openLightbox(this.src)"></div>
</section>

<div class="lightbox" id="lightbox" onclick="this.style.display='none'"><img id="lightbox-img" src=""></div>

<?php include('footer.php'); ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true, duration: 1000 });
    
    function checkLocation(val) {
        const box = document.getElementById('address_box');
        box.style.display = (val === 'On-Location') ? 'block' : 'none';
    }

    function openLightbox(src) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox').style.display = 'flex';
    }
</script>
</body>
</html>