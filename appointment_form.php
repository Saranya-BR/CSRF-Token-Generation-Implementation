<?php
// Start the session to access CSRF token
session_start();

// Redirect to index if no session/token (for security)
if (!isset($_SESSION['csrf_token'])) {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="./assets/form.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="navbar-brand">Clinic Appointment System</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
        <a href="index.php" class="back-link">← Back to Home</a>
    
        <div class="card">
            <h2>Book Appointment</h2>
            <p class="subtitle">Fill in your details below</p>
            
            <form action="process_appointment.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                
                <div class="form-group">
                    <label for="patient_name">Patient Name</label>
                    <input type="text" id="patient_name" name="patient_name" placeholder="Full name" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="patient_email">Email</label>
                        <input type="email" id="patient_email" name="patient_email" placeholder="email@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="patient_mobile">Mobile</label>
                        <input type="text" id="patient_mobile" name="patient_mobile" placeholder="+91 98765 43210" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="appointment_date">Date</label>
                        <input type="date" id="appointment_date" name="appointment_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="appointment_time">Time</label>
                        <input type="time" id="appointment_time" name="appointment_time" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="reason">Reason for Visit</label>
                    <textarea id="reason" name="reason" placeholder="Brief description" required></textarea>
                </div>
                
                <button type="submit" class="btn">Submit Appointment</button>
            </form>
        </div>
    </div>
    </div>
</body>
</html>