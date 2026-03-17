<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['book'])){

    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    $user_id = $_SESSION['user_id'];

    // Prevent booking past dates
    if($date < date("Y-m-d")){
        $error = "You cannot book a past date.";
    }else{

        // Find available table
        $sql = "SELECT * FROM cafe_tables 
                WHERE capacity >= ?
                AND table_id NOT IN (
                    SELECT table_id FROM bookings 
                    WHERE booking_date = ?
                    AND booking_time = ?
                    AND status != 'Cancelled'
                )
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $guests, $date, $time);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $table = $result->fetch_assoc();
            $table_id = $table['table_id'];
            $status = "Confirmed";

            // Insert booking
            $insert = "INSERT INTO bookings 
                      (user_id, table_id, booking_date, booking_time, guests, status)
                      VALUES (?,?,?,?,?,?)";

            $stmt2 = $conn->prepare($insert);
            $stmt2->bind_param("iissis", $user_id, $table_id, $date, $time, $guests, $status);

            if($stmt2->execute()){
                $success = "Booking Confirmed!";
            }else{
                $error = "Booking failed!";
            }

        }else{
            $error = "No Table Available!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Table</title>


<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#4facfe,#00f2fe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0;
}

form{
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.1);
    width:320px;
    text-align:center;
}

h2{
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#4facfe;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#00c3ff;
}

.success{
    color:green;
}

.error{
    color:red;
}
</style>

</head>

<body>

<form method="POST">
<h2>Book Table</h2>

<?php 
if(isset($success)) echo "<p class='success'>$success</p>";
if(isset($error)) echo "<p class='error'>$error</p>";
?>
<a href="my_bookings.php">My Reservations</a>
<input type="date" name="date" required>
<input type="time" name="time" required>
<input type="number" name="guests" placeholder="Number of Guests" required min="1">

<button name="book">Book Table</button>
<a href="index.php">Home Page</a>

</form>

</body>
</html>