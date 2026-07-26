<?php
session_start();
include "config.php";

// Check login
if(!isset($_SESSION['email'])){
    echo "Teacher not logged in";
    exit();
}

$teacher_email = $_SESSION['email'];

// Get form data safely
$title   = $_POST['exam_title'] ?? '';
$subject = $_POST['subject'] ?? '';
$start   = $_POST['start_time'] ?? '';
$end     = $_POST['end_time'] ?? '';

// ✅ Validation
if(empty($title) || empty($subject) || empty($start) || empty($end)){
    echo "<script>alert('All fields are required'); window.history.back();</script>";
    exit();
}

if($end <= $start){
    echo "<script>alert('End time must be after start time'); window.history.back();</script>";
    exit();
}

// ✅ Insert (better: draft first)
$sql = "INSERT INTO exams (exam_title, subject, start_time, end_time, status, teacher_email)
        VALUES ('$title', '$subject', '$start', '$end', 'draft', '$teacher_email')";

if($conn->query($sql)){

    $exam_id = $conn->insert_id;

    // ✅ Redirect correctly
header("Location: ../frontend/add_question.php?exam_id=$exam_id");  
exit();
}else{
    echo "Error: " . $conn->error;
}
?>