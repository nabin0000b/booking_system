<?php
include 'db.php';

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name,email,password) 
            VALUES ('$name','$email','$password')";

    if($conn->query($sql)){
        $message = "Registration Successful!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Café Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #6f4e37, #c19a6b);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }

        .btn-custom {
            background-color: #6f4e37;
            color: white;
        }

        .btn-custom:hover {
            background-color: #5a3d2b;
            color: white;
        }

        .form-control:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 0 0.2rem rgba(111,78,55,0.25);
        }
    </style>
</head>

<body>

<div class="register-card">
    <h3 class="text-center mb-4">☕ Create Account</h3>

    <?php if($message != ""): ?>
        <div class="alert alert-info text-center">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text" name="name" class="form-control"
                   placeholder="Full Name" required>
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="form-control"
                   placeholder="Email Address" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control"
                   placeholder="Password" required>
        </div>

        <div class="d-grid">
            <button name="register" class="btn btn-custom">
                Register
            </button>
        </div>

        <div class="text-center mt-3">
            <small>
                Already have an account?
                <a href="login.php">Login here</a>
            </small>
        </div>

    </form>
</div>

</body>
</html>