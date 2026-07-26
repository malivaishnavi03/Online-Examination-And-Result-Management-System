<?php
include "config.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check email exists
$check = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($check);

if ($result->num_rows > 0) {
    header("Location: ../frontend/login.php?error=email_exists");
    exit();
}

// Encrypt password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ================= ROLE BASED INSERT =================

if ($role == 'student') {

    $prn = $_POST['prn'] ?? '';
    $course = $_POST['course'] ?? '';
    $roll_no = $_POST['roll_no'] ?? '';
    $year = $_POST['year'] ?? '';

    $sql = "INSERT INTO users 
    (name, email, password, role, prn, course, roll_no, year)
    VALUES 
    ('$name', '$email', '$hashed_password', '$role', '$prn', '$course', '$roll_no', '$year')";

} else {

    $contact = $_POST['contact'] ?? '';

    $sql = "INSERT INTO users 
    (name, email, password, role, contact)
    VALUES 
    ('$name', '$email', '$hashed_password', '$role', '$contact')";
}

// Execute
if ($conn->query($sql) === TRUE) {
    header("Location: ../frontend/login.php?success=registered");
    exit();
} else {
    die("SQL Error: " . $conn->error);
}
?>