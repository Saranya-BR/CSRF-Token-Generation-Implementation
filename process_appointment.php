<?php
session_start();

include 'config.php';

// Check if CSRF token is present in POST
if (!isset($_POST['csrf_token'])) {
    echo "CSRF token missing. Request blocked.";
    exit;
}

// Validate CSRF token
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo "Invalid CSRF token. Form rejected.";
    echo $_SESSION['csrf_token'];
    exit;
}

// Retrieve form data (assuming required fields are filled; add more validation in production)
$patient_name = $_POST['patient_name'];
$patient_email = $_POST['patient_email'];
$patient_mobile = $_POST['patient_mobile'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$reason = $_POST['reason'];

// Prepare SQL insert statement
$sql = "INSERT INTO appointments (patient_name, patient_email, patient_mobile, appointment_date, appointment_time, reason) 
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

// Bind parameters
mysqli_stmt_bind_param($stmt, "ssssss", $patient_name, $patient_email, $patient_mobile, $appointment_date, $appointment_time, $reason);

// Execute the statement
if (mysqli_stmt_execute($stmt)) {
    // Get the inserted ID
    $id = mysqli_insert_id($conn);
    echo "Appointment booked successfully! ID: " . $id;
} else {
    // Show SQL error on failure
    echo "Error: " . mysqli_error($conn);
}

// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
