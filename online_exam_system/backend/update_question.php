<?php
include 'config.php';

$id = $_POST['id'];
$exam_id = $_POST['exam_id'];

$question = $_POST['question'];
$option1 = $_POST['option1'];
$option2 = $_POST['option2'];
$option3 = $_POST['option3'];
$option4 = $_POST['option4'];
$correct = $_POST['correct_answer'];

$conn->query("UPDATE questions SET 
    question='$question',
    option1='$option1',
    option2='$option2',
    option3='$option3',
    option4='$option4',
    correct_answer='$correct'
WHERE question_id='$id'");

header("Location: ../frontend/edit_exam.php?id=$exam_id");
exit();
?>