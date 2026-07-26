<?php
ob_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "online_exam_db";

$conn = new mysqli($servername, $username, $password, $database, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Session settings
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.gc_maxlifetime', 3600);

    session_set_cookie_params(3600);

    session_start();
}
?>