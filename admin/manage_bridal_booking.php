<?php
include('../config/db.php');

// Update Status Logic
if(isset($_POST['update_status'])) {
    $id = $_POST['row_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE bridal_bookings SET status = '$new_status' WHERE id = $id");
}

$bookings = $conn->query("SELECT * FROM bridal_bookings ORDER BY event_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bridal Manager | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 40px; }
        .header { background: #D8017E; color: white; padding: 20px; border-radius: 15px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;}
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fafafa; font-size: 0.8rem; color: #888; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .Inquiry { background: #e3f2fd; color: #1976d2; }
        .Confirmed { background: #e8f5e9; color: #2e7d32; }
        .img-preview { width: 40px; height: 40px; border-radius: 5px; object-fit: cover; margin-right: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="header">
    <h2><i class="fas fa-crown"></i> Bridal Booking Inquiries</h2>
    <span>Total: <?= $bookings->num_rows ?></span>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Event Date</th>
                <th>Service Details</th>
                <th>Style Refs</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $bookings->fetch_assoc()): ?>
            <tr>
                <td style="color:#D8017E; font-weight:bold;">#<?= $row['inquiry_id'] ?></td>
                <td><b><?= $row['customer_name'] ?></b><br><small><?= $row['customer_phone'] ?></small></td>
                <td><i class="far fa-calendar"></i> <?= date('d M Y', strtotime($row['event_date'])) ?></td>
                <td>
                    <small>Type: <?= $row['location_type'] ?></small><br>
                    <small>Dur: <?= $row['booking_type'] ?></small><br>
                    <small>Team: <?= $row['bridesmaids_count'] ?> members</small>
                </td>
                <td>
                    <?php 
                        $imgs = json_decode($row['style_references'], true);
                        if(!empty($imgs)) {
                            foreach($imgs as $img) {
                                echo "<a href='../uploads/bridal_suggestion/$img' target='_blank'><img src='../uploads/bridal_suggestion/$img' class='img-preview'></a>";
                            }
                        } else { echo "No images"; }
                    ?>
                </td>
                <td><span class="status-badge <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                <td>
                    <form method="POST" style="display:flex; gap:5px;">
                        <input type="hidden" name="row_id" value="<?= $row['id'] ?>">
                        <select name="status" style="padding:5px; border-radius:5px;">
                            <option value="Inquiry" <?= $row['status']=='Inquiry'?'selected':'' ?>>Inquiry</option>
                            <option value="Consultation Scheduled" <?= $row['status']=='Consultation Scheduled'?'selected':'' ?>>Consultation</option>
                            <option value="Advance Paid" <?= $row['status']=='Advance Paid'?'selected':'' ?>>Advance Paid</option>
                            <option value="Confirmed" <?= $row['status']=='Confirmed'?'selected':'' ?>>Confirmed</option>
                        </select>
                        <button type="submit" name="update_status" style="background:#D8017E; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;"><i class="fas fa-save"></i></button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>