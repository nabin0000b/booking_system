<?php
session_start();
include 'db.php';

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$total = $conn->query("SELECT COUNT(*) as total FROM bookings")
              ->fetch_assoc()['total'];

$available = $conn->query("SELECT COUNT(*) as total FROM cafe_tables")
                  ->fetch_assoc()['total'];

echo "<h2>Admin Dashboard</h2>";
echo "Total Bookings: " . $total . "<br>";
echo "Total Tables: " . $available . "<br>";
?>

<?php
$sql = "SELECT bookings.*, users.name AS username
        FROM bookings
        JOIN users ON bookings.user_id = users.id";

$result = $conn->query($sql);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>User Name</th>
        <th>Date</th>
        <th>Time</th>
        <th>Guests</th>
      </tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['booking_id']}</td>
            <td>{$row['username']}</td>
            <td>{$row['booking_date']}</td>
            <td>{$row['booking_time']}</td>
            <td>{$row['guests']}</td>
          </tr>";
}

echo "</table>";
?>

