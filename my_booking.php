<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* CANCEL BOOKING */
if(isset($_GET['cancel_id'])){

    $cancel_id = $_GET['cancel_id'];

    $delete = "DELETE FROM bookings 
               WHERE booking_id='$cancel_id' 
               AND user_id='$user_id'";

    if($conn->query($delete)){
        $message = "Reservation cancelled successfully.";
    }
}

/* GET USER BOOKINGS */
$sql = "SELECT * FROM bookings 
        WHERE user_id='$user_id' 
        ORDER BY booking_date, booking_time";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Reservations</title>

<style>

body{
    font-family: Arial;
    background: linear-gradient(135deg,#4facfe,#00f2fe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0;
}

.container{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 20px rgba(0,0,0,0.1);
    width:600px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

a{
    color:red;
    text-decoration:none;
}

.message{
    color:green;
    text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h2>My Reservations</h2>

<?php
if(isset($message)){
    echo "<p class='message'>$message</p>";
}
?>

<table>

<tr>
<th>Date</th>
<th>Time</th>
<th>Guests</th>
<th>Action</th>
</tr>

<?php
if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){
?>

<tr>

<td><?php echo $row['booking_date']; ?></td>

<td><?php echo $row['booking_time']; ?></td>

<td><?php echo $row['guests']; ?></td>

<td>

<a href="my_bookings.php?cancel_id=<?php echo $row['booking_id']; ?>"
onclick="return confirm('Cancel this reservation?');">
Cancel
</a>

</td>

</tr>

<?php
    }

}else{
    echo "<tr><td colspan='4'>No reservations found.</td></tr>";
}
?>

</table>

<br>

<a href="book.php">Book Another Table</a>

</div>

</body>
</html>