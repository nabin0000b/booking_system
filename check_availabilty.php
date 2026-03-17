<?php
include 'db.php';

$date = $_POST['date'];
$time = $_POST['time'];
$guests = $_POST['guests'];

$sql = "SELECT * FROM cafe_tables 
        WHERE capacity >= $guests
        AND table_id NOT IN (
            SELECT table_id FROM bookings 
            WHERE booking_date='$date'
            AND booking_time='$time'
        )";

$result = $conn->query($sql);

if($result->num_rows > 0){
    echo "Available";
} else {
    echo "Fully Booked";
}
?>