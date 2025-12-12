<?php
// Start the session
session_start();

// Generate CSRF token if it doesn't exist
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment System</title>
    <link rel="stylesheet" href="./assets/index.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="navbar-brand">Clinic Appointment System</a>
           
        </div>
    </nav>

    <div class="main-content">
        <div class="card">
            <h1>Appointment System</h1>
            <p>Book your appointment quickly and easily</p>
            
            <a href="appointment_form.php" class="btn">Book Appointment</a>
           
        </div>
    </div>
</body>
</html>