<?php
include('../config/db.php');

// --- Handle Admin Manual Booking ---
if (isset($_POST['admin_book'])) {
    $bid = "ADM" . strtoupper(substr(md5(time()), 0, 5));
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $sid = $_POST['service_id'];
    $b_date = mysqli_real_escape_string($conn, $_POST['admin_date']); // Custom date for admin
    $time = $_POST['selected_time'];

    $sql = "INSERT INTO salon_bookings (booking_id, customer_name, customer_phone, service_id, booking_date, booking_time, status) 
            VALUES ('$bid', '$name', '$phone', '$sid', '$b_date', '$time', 'Confirmed')";
    mysqli_query($conn, $sql);
    header("Location: manage_booking.php");
    exit();
}

// --- Dynamic Query Logic ---
// If a date is selected, filter by it. Otherwise, show ALL bookings.
$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : '';

if (!empty($filter_date)) {
    $query = "SELECT b.*, s.service_name FROM salon_bookings b 
              JOIN salon_services s ON b.service_id = s.id 
              WHERE b.booking_date = '$filter_date' ORDER BY b.booking_date DESC, b.booking_time ASC";
} else {
    // FIXED: Now shows ALL bookings from the database by default
    $query = "SELECT b.*, s.service_name FROM salon_bookings b 
              JOIN salon_services s ON b.service_id = s.id 
              ORDER BY b.booking_date DESC, b.booking_time ASC";
}

$bookings = $conn->query($query);

// Slot Availability calculation (still based on a specific day for the visual map)
$map_date = !empty($filter_date) ? $filter_date : date('Y-m-d');
$booked_slots_res = $conn->query("SELECT booking_time FROM salon_bookings WHERE booking_date = '$map_date'");
$booked_arr = [];
while($r = $booked_slots_res->fetch_assoc()) { $booked_arr[] = substr($r['booking_time'], 0, 5); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Global Booking Manager | Rlaunch Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --p-plum: #5C3749; --p-red: #E32619; --p-green: #28a745; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 30px; }
        .admin-wrapper { max-width: 1400px; margin: auto; }

        /* Header Layout */
        .admin-header { 
            background: var(--p-plum); color: white; padding: 25px 40px; 
            border-radius: 20px; display: flex; justify-content: space-between; 
            align-items: center; margin-bottom: 30px; 
        }
        .filter-form input { padding: 10px; border-radius: 8px; border: none; font-weight: bold; outline: none; }
        .reset-btn { background: var(--p-red); color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; font-size: 0.8rem; margin-right: 10px; }

        .main-grid { display: grid; grid-template-columns: 2.5fr 1fr; gap: 30px; }

        /* Table Design */
        .table-card { background: var(--white); border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 15px; background: #f8f9fa; color: #888; text-transform: uppercase; font-size: 0.7rem; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 0.85rem; }
        .id-badge { color: var(--p-red); font-weight: bold; font-family: monospace; }
        .date-cell { background: #fff5f5; padding: 5px 10px; border-radius: 5px; font-weight: 600; color: var(--p-plum); }

        /* Sidebar UI */
        .sidebar-card { background: var(--white); border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 30px; }
        .slot-pill { display: inline-block; padding: 6px 10px; margin: 3px; border-radius: 5px; font-size: 0.7rem; font-weight: bold; border: 1px solid #eee; }
        .booked { background: #fee2e2; color: #ef4444; }
        .free { background: #dcfce7; color: #16a34a; }

        .admin-form input, .admin-form select { width: 100%; padding: 12px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; }
        .admin-submit { width: 100%; padding: 15px; background: var(--p-red); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .admin-submit:hover { background: var(--p-plum); }
    </style>
</head>
<body>

<div class="admin-wrapper">
    
    <div class="admin-header">
        <div>
            <h2 style="margin:0;"><i class="fas fa-list-ul"></i> All Salon Bookings</h2>
            <p style="margin:5px 0 0; opacity: 0.7; font-size: 0.9rem;">
                <?= !empty($filter_date) ? "Filtered by: ".date('d M Y', strtotime($filter_date)) : "Showing every entry in the database" ?>
            </p>
        </div>
        <div class="filter-form">
            <form method="GET">
                <?php if(!empty($filter_date)): ?>
                    <a href="manage_booking.php" class="reset-btn">SHOW ALL</a>
                <?php endif; ?>
                <input type="date" name="filter_date" value="<?= $filter_date ?>" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <div class="main-grid">
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Date & Time</th>
                        <th>Customer Details</th>
                        <th>Service</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($bookings->num_rows > 0): ?>
                        <?php while($row = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td class="id-badge">#<?= $row['booking_id'] ?></td>
                            <td>
                                <span class="date-cell"><?= date('d M Y', strtotime($row['booking_date'])) ?></span><br>
                                <small style="display:block; margin-top:5px;"><i class="far fa-clock"></i> <?= date('h:i A', strtotime($row['booking_time'])) ?></small>
                            </td>
                            <td>
                                <b><?= $row['customer_name'] ?></b><br>
                                <i class="fas fa-phone-alt" style="font-size:0.7rem; color:#aaa;"></i> <?= $row['customer_phone'] ?>
                            </td>
                            <td><?= $row['service_name'] ?></td>
                            <td><span style="color:var(--p-green); font-weight:bold;"><?= $row['status'] ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding:100px; opacity:0.5;">No booking records found in database.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sidebar-card">
            <h3>Daily Slot Map</h3>
            <p style="font-size: 0.75rem; color:#888; margin-bottom: 15px;">Viewing availability for: <b><?= date('d M Y', strtotime($map_date)) ?></b></p>
            <div style="margin-bottom: 30px;">
                <?php
                $start = strtotime('10:00'); $end = strtotime('20:00');
                for($i = $start; $i <= $end; $i += 1800) {
                    $t = date('H:i', $i);
                    $cls = in_array($t, $booked_arr) ? 'booked' : 'free';
                    echo "<span class='slot-pill $cls'>$t</span>";
                }
                ?>
            </div>

            <div class="admin-form">
                <h4 style="margin-bottom:15px; border-bottom: 1px solid #eee; padding-bottom:10px;"><i class="fas fa-plus-circle"></i> New Admin Booking</h4>
                <form method="POST">
                    <input type="date" name="admin_date" value="<?= $map_date ?>" required>
                    <input type="text" name="name" placeholder="Client Name" required>
                    <input type="text" name="phone" placeholder="Phone Number" required>
                    <select name="service_id" required>
                        <?php 
                        $srv = $conn->query("SELECT id, service_name FROM salon_services");
                        while($s = $srv->fetch_assoc()) echo "<option value='".$s['id']."'>".$s['service_name']."</option>";
                        ?>
                    </select>
                    <select name="selected_time" required>
                        <option value="">Select Time Slot</option>
                        <?php
                        for($i = $start; $i <= $end; $i += 1800) {
                            $t = date('H:i', $i);
                            echo "<option value='$t'>$t</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" name="admin_book" class="admin-submit">ADD BOOKING</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>