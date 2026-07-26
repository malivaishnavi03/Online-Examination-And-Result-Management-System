<?php
include '../backend/config.php';

$exam_id = $_GET['exam_id'] ?? 0;

// Count questions
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM questions WHERE exam_id=?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

$count = $res['total']; // ✅ FIXED
?>

<h2>Add Questions (<?php echo $count; ?>/10)</h2>

<?php if($count < 10) { ?>

<form action="../backend/add_question.php" method="POST">

    <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

    <input type="text" name="question" placeholder="Enter Question" required><br><br>

    <input type="text" name="option1" placeholder="Option 1" required><br>
    <input type="text" name="option2" placeholder="Option 2" required><br>
    <input type="text" name="option3" placeholder="Option 3" required><br>
    <input type="text" name="option4" placeholder="Option 4" required><br><br>
    <p>Write only Number of correct answer(eg.,correct_answer :2)</p>

    <input type="text" name="correct_answer" placeholder="Correct Answer" required><br><br>
    <input type="number" name="marks" placeholder="Enter Marks (e.g., 5 or 10)" required>
    

    <button type="submit">Add Question</button>
</form>

<?php } else { ?>
    <h3>✅ 10 Questions Added</h3>
<?php } ?>

<hr>

<h3>Questions List</h3>

<?php
$stmt2 = $conn->prepare("SELECT * FROM questions WHERE exam_id=?");
$stmt2->bind_param("i", $exam_id);
$stmt2->execute();
$q = $stmt2->get_result();while($row = $q->fetch_assoc()) {
?>
<div class="question-card">
        <b><?php echo $row['question']; ?></b><br>
        <?php echo $row['option1']; ?><br>
        <?php echo $row['option2']; ?><br>
        <?php echo $row['option3']; ?><br>
        <?php echo $row['option4']; ?><br>
    </div>
<?php } ?>
<hr>



<form action="../backend/publish_exam.php" method="POST">
    <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

    <?php if($count == 10) { ?>
        <!-- ✅ ACTIVE BUTTON -->
        <button type="submit" class="publish-btn active">
             Publish Exam
        </button>
    <?php } else { ?>
        <!-- ❌ DISABLED BUTTON -->
        <button type="button" class="publish-btn disabled" disabled>
            ❌ Add questions <?php echo 10 - $count; ?> then Publish Exam
        </button>
    <?php } ?>
    <br>
    <br>
    <a href="teacher_dashboard.php" class="btn" style="color: #e6f7ff;">🏠 Dashboard</a>

</form>
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 30px;

    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #e6f7ff;
}

/* Glass form */
form {
    background: rgba(0, 20, 50, 0.6);
    padding: 25px;
    border-radius: 15px;

    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 200, 255, 0.2);

    box-shadow: 0 5px 20px rgba(0, 150, 255, 0.2);
    margin-bottom: 20px;

    animation: fadeIn 0.6s ease;
}

/* Heading */
h2, h3 {
    color: #00e5ff;
}

/* Inputs */
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;

    border-radius: 8px;
    border: none;

    background: rgba(255,255,255,0.1);
    color: white;
}

/* Button */
button {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;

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

/* Question Cards */
.question-card {
    background: rgba(0, 20, 50, 0.6);
    padding: 15px;
    margin: 15px 0;
    border-radius: 12px;

    border: 1px solid rgba(0, 200, 255, 0.2);
    box-shadow: 0 5px 15px rgba(0,150,255,0.2);

    transition: 0.3s;
    animation: slideUp 0.5s ease;
}

/* Hover effect */
.question-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 20px rgba(0,200,255,0.5);
}

/* Correct answer highlight */
.correct {
    color: #00ffcc;
    font-weight: bold;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
/* Publish Button */
.publish-btn {
    width: 100%;
    padding: 14px;
    margin-top: 15px;

    border-radius: 10px;
    border: none;

    font-size: 16px;
    font-weight: bold;

    transition: 0.3s;
}

/* Active */
.publish-btn.active {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    cursor: pointer;
}

.publish-btn.active:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px #00e5ff;
}

/* Disabled */
.publish-btn.disabled {
    background: #555;
    color: #aaa;
    cursor: not-allowed;
}
</style>