<?php
include "config.php";

$exam_id = $_POST['exam_id'];

$sql = "UPDATE exams SET status='published' WHERE exam_id='$exam_id'";

if ($conn->query($sql)) {
    echo "<script>alert('Exam Published'); window.location.href='../frontend/create_exam.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>