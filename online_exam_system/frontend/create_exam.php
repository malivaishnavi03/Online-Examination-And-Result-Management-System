<?php
error_reporting(0);
?>
<?php
include '../backend/config.php';

// Get selected exam
$selected_exam = $_GET['exam_id'] ?? '';

// Fetch all exams for dropdown
$exam_result = $conn->query("SELECT * FROM exams");

// Count questions for selected exam
$count = 0;
$q_result = null;
if($selected_exam != ''){
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM questions WHERE exam_id=?");
$stmt->bind_param("i", $selected_exam);
$stmt->execute();
$result = $stmt->get_result();
$count_row = $result->fetch_assoc();
$count = $count_row['total'];

    // Fetch questions (ONLY 10)
    $q_result = $conn->query("SELECT * FROM questions WHERE exam_id='$selected_exam' LIMIT 10");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Exam</title>
    <style id="createExamUI">
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 30px;

    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #e6f7ff;
}

/* Glass container */
form, .card {
    background: rgba(0, 20, 50, 0.6);
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 15px;

    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 200, 255, 0.2);

    box-shadow: 0 5px 20px rgba(0, 150, 255, 0.2);
}
/*Calender colo*/
input[type="datetime-local"]::-webkit-calendar-picker-indicator {
    filter: brightness(0) invert(1);
}

/* Headings */
h2 {
    color: #00e5ff;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;

    border-radius: 8px;
    border: none;

    background: rgba(255,255,255,0.1);
    color: white;
}

/* Buttons */
button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;

    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    font-weight: bold;
    cursor: pointer;

    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px #00e5ff;
}

button:disabled {
    background: gray;
    cursor: not-allowed;
}

/* Question cards */
.question-box {
    background: rgba(0, 20, 50, 0.6);
    padding: 15px;
    margin: 15px 0;
    border-radius: 12px;

    border: 1px solid rgba(0, 200, 255, 0.2);
    transition: 0.3s;
}

.question-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 15px rgba(0,200,255,0.5);
}

/* Action buttons */
.action-btn {
    padding: 5px 12px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    margin-right: 5px;
    font-size: 13px;
}

.delete {
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
}

.edit {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
}

.action-btn:hover {
    transform: scale(1.05);
}
select option {
    background: #1e2a38;   /* dark background */
    color: #ffffff;        /* white text */
}

/* Divider */
hr {
    border: 1px solid rgba(255,255,255,0.1);
}

/* Animation */
form, .question-box {
    animation: fadeIn 0.6s ease;
}


@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px);}
    to { opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>

<h2>Create Exam</h2>

<!-- ✅ Create Exam -->
 
<form action="../backend/create_exam.php" method="POST">

<?php
$subject_result = $conn->query("SELECT DISTINCT subject_name FROM subjects");
?>

<label>Select Subject:</label>
<select name="subject" required>
    <option value="">Select Subject</option>

    <?php while($sub = $subject_result->fetch_assoc()) { ?>
        <option value="<?php echo $sub['subject_name']; ?>">
            <?php echo $sub['subject_name']; ?>
        </option>
    <?php } ?>
</select>

<input type="text" name="exam_title" placeholder="Enter Exam Title" required>

<label>Start Time:</label>
<input type="datetime-local" name="start_time" required>

<label>End Time:</label>
<input type="datetime-local" name="end_time" required>

<button type="submit">Create Exam</button>

</form>
<a href="teacher_dashboard.php">
    <button>Go to Dashboard</button>
</a>
<!--hr>


<hr>

<?php if($selected_exam != '') { ?>

<h2>Add Question</h2>

<!-- ✅ Add Question -->
<form action="../backend/add_question.php" method="POST">

    <input type="hidden" name="exam_id" value="<?php echo $selected_exam; ?>">

    <input type="text" name="question" placeholder="Enter Question" required><br><br>

    <input type="text" name="option1" placeholder="Option 1" required><br>
    <input type="text" name="option2" placeholder="Option 2" required><br>
    <input type="text" name="option3" placeholder="Option 3" required><br>
    <input type="text" name="option4" placeholder="Option 4" required><br><br>

    <input type="text" name="correct_answer" placeholder="Correct Answer" required><br><br>
    
    <?php if($count < 10) { ?>
        <button type="submit">Add Question</button>
    <?php } else { ?>
        <button type="button" disabled>Limit Reached (10 Questions)</button>
    <?php } ?>

</form>

<hr>

<h2>Added Questions (<?php echo $count; ?>/10)</h2>

<!-- ✅ Show Questions -->
<?php while($q = $q_result->fetch_assoc()) { ?>

    <div class="question-box">

        <b>Q:</b> <?php echo htmlspecialchars($q['question']); ?><br>

         <?php echo htmlspecialchars($q['option1']); ?><br>
         <?php echo htmlspecialchars($q['option2']); ?><br>
         <?php echo htmlspecialchars($q['option3']); ?><br>
         <?php echo htmlspecialchars($q['option4']); ?><br>

        <b>Correct:</b> <?php echo htmlspecialchars($q['correct_answer']); ?><br><br>

        <!-- Delete -->
        <a class="action-btn delete" 
   href="../backend/delete_question.php?id=<?php echo $q['question_id']; ?>"
   onclick="return confirm('Delete this question?')">
   🗑 Delete
</a>

<a class="action-btn edit" 
   href="edit_question.php?id=<?php echo $q['question_id']; ?>">
   ✏ Edit
</a>
    </div>

<?php } ?>

<hr>



<!-- ✅ Publish Button -->
<form action="../backend/publish_exam.php" method="POST">

<input type="hidden" name="exam_id" value="<?php echo $selected_exam; ?>">

<?php if($count == 10) { ?>
    <button type="submit">✅ Publish Exam</button>
<?php } else { ?>
    <button type="button" disabled >
        ❌ Add 10 Questions First (<?php echo $count; ?>/10) then Publish Exam.
    </button>
<?php } ?>

</form>

<?php } ?>

</body>
</html>