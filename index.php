<?php
include 'db.php';

// Count total tables
$totalTables = $conn->query("SELECT COUNT(*) as total FROM cafe_tables")
                    ->fetch_assoc()['total'];

// Count booked tables for today
$today = date("Y-m-d");

$bookedTables = $conn->query("SELECT COUNT(DISTINCT table_id) as total 
                              FROM bookings 
                              WHERE booking_date='$today'")
                              ->fetch_assoc()['total'];

$availableTables = $totalTables - $bookedTables;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Café Online Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- NAVIGATION BAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">☕ My Café</a>

        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
            <a href="book.php" class="btn btn-warning btn-sm">Book Now</a>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
            <a href="register.php" class="btn btn-outline-light btn-sm">Register</a>
            <a href="my_bookings.php" class="btn btn-outline-light btn-sm">My Bookings</a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="bg-light text-center p-5">
    <div class="container">
        <h1 class="display-4">Welcome to My Café ☕</h1>
        <p class="lead">
            Reserve your table online and avoid waiting during busy hours.
        </p>

        <a href="book.php" class="btn btn-warning btn-lg">
            Book a Table Now
        </a>
    </div>
</section>

<!-- NEPALI MENU SECTION -->
<section class="p-5 bg-white">
    <div class="container text-center">
        <h2 class="mb-4" style="color:#d35400;">नेपाली मेनु / Nepali Menu</h2>
        <div class="row justify-content-center g-4">

            <!-- Menu Item Example -->
            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">दाल भात तरकारी</h5>
                        <p class="card-text">Lentil soup with rice & veggies</p>
                        <span class="fw-bold text-success">₹200</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">म:म:</h5>
                        <p class="card-text">Steamed or fried dumplings</p>
                        <span class="fw-bold text-success">₹150</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">सेलरोटी</h5>
                        <p class="card-text">Traditional sweet rice bread</p>
                        <span class="fw-bold text-success">₹50</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">चटपटे</h5>
                        <p class="card-text">Spicy puffed rice snack</p>
                        <span class="fw-bold text-success">₹100</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">आलु तामा</h5>
                        <p class="card-text">Potato & bamboo shoot curry</p>
                        <span class="fw-bold text-success">₹180</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">चिकन करी</h5>
                        <p class="card-text">Chicken curry with rice</p>
                        <span class="fw-bold text-success">₹250</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title">गुन्द्रुक</h5>
                        <p class="card-text">Fermented leafy greens soup</p>
                        <span class="fw-bold text-success">₹150</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- REAL-TIME AVAILABILITY SECTION -->
<section class="p-5">
    <div class="container text-center">
        <h2>Today's Availability</h2>
        <div class="row mt-4">

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5>Total Tables</h5>
                        <h2><?php echo $totalTables; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5>Booked Today</h5>
                        <h2><?php echo $bookedTables; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5>Available Now</h5>
                        <h2 class="text-success">
                            <?php echo $availableTables; ?>
                        </h2>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="bg-dark text-white p-5">
    <div class="container text-center">
        <h2>Why Book Online?</h2>
        <p>
            ✔ Avoid long waiting times <br>
            ✔ Real-time table availability <br>
            ✔ Instant booking confirmation <br>
            ✔ Better seating management
        </p>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-light text-center p-3">
    <p>© 2026 My Café | Online Booking System Project</p>
</footer>

</body>
</html>