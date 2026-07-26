<?php
include '../backend/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_POST['exam_id'])){
    die("Exam ID missing");
}

$exam_id = (int) $_POST['exam_id'];
$question = $_POST['question'];
$option1 = $_POST['option1'];
$option2 = $_POST['option2'];
$option3 = $_POST['option3'];
$option4 = $_POST['option4'];
$correct = $_POST['correct_answer'];

$marks = $_POST['marks'];

$stmt = $conn->prepare("
INSERT INTO questions 
(exam_id, question, option1, option2, option3, option4, correct_answer, marks)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("issssssi",
    $exam_id,
    $question,
    $option1,
    $option2,
    $option3,
    $option4,
    $correct,
    $marks
);

if($stmt->execute()){
header("Location: /online_exam_system/frontend/add_question.php?exam_id=$exam_id");
exit();}
?>