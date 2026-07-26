<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "Invalid request";
    exit();
}

$id = $_GET['id'];

$conn->query("DELETE FROM questions WHERE question_id='$id'");

header("Location: ../frontend/create_exam.php");
exit();
?>