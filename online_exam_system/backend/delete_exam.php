<?php
include("config.php");

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM exams WHERE exam_id = '$id'";
    mysqli_query($conn, $query);

    header("Location: ../frontend/teacher_dashboard.php");
}
?>