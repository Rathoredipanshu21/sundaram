<?php
include('config/db.php');

$date = $_GET['date'] ?? date('Y-m-d');

// 1. Get all booked slots for this date
$booked_slots = [];
$query = "SELECT booking_time FROM salon_bookings WHERE booking_date = '$date'";
$result = $conn->query($query);
while($row = $result->fetch_assoc()) {
    // Store only the H:i part for comparison
    $booked_slots[] = date('H:i', strtotime($row['booking_time']));
}

// 2. Define Salon Timing (10:00 AM to 08:00 PM)
$start = strtotime('10:00');
$end = strtotime('20:00');
$interval = 1800; // 30 minutes in seconds

$slots = [];
for ($i = $start; $i <= $end; $i += $interval) {
    $time_str = date('H:i', $i);
    $display_time = date('h:i A', $i);
    
    // Check if slot is already booked
    $status = in_array($time_str, $booked_slots) ? 'booked' : 'available';
    
    $slots[] = [
        'time' => $time_str,
        'display' => $display_time,
        'status' => $status
    ];
}

header('Content-Type: application/json');
echo json_encode($slots);
?>