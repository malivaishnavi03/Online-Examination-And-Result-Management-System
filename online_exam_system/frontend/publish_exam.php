<?php
include('../backend/config.php');

$id = $_GET['id'];

// update status to published
$conn->query("UPDATE exams SET status='published' WHERE exam_id=$id");

// redirect back to dashboard
header("Location: teacher_dashboard.php");
?>