<?php
session_start();
include '../backend/config.php';

date_default_timezone_set('Asia/Kolkata');

// ✅ Get exam id
$exam_id = $_GET['exam_id'] ?? 0;

// ✅ Fetch exam data
$result = $conn->query("SELECT * FROM exams WHERE exam_id=$exam_id");

if($result->num_rows == 0){
    echo "Exam not found";
    exit();
}

$exam = $result->fetch_assoc(); // 🔥 THIS WAS MISSING

// ✅ Time check
$current = time();
$start = strtotime($exam['start_time']);
$end = strtotime($exam['end_time']);


// CONDITIONS
if ($current < $start) {
    echo "⏳ Exam not started yet";
    exit();
} elseif ($current > $end) {
    echo "❌ Exam already ended";
    exit();
}

// ✅ If here → exam allowed
echo "✅ Exam Started <br><br>";
$user_email = $_SESSION['email'];

// ==========================
// 1. CHECK EXAM TIME
// ==========================
$exam = $conn->query("SELECT * FROM exams WHERE exam_id='$exam_id'");
$data = $exam->fetch_assoc();

$current_time = date("Y-m-d H:i:s");




// ==========================
// 2. CHECK ALREADY ATTEMPTED
// ==========================
$check = $conn->query("
    SELECT * FROM results 
    WHERE user_email='$user_email' AND exam_id='$exam_id'
");

if ($check->num_rows > 0) {
    echo "<script>
        alert('❌ You already attempted this exam!');
        window.location.href = 'student_dashboard.php';
    </script>";
    exit();
}

// ==========================
// 3. FETCH QUESTIONS
// ==========================
$q = $conn->query("SELECT * FROM questions WHERE exam_id='$exam_id'");

if ($q->num_rows == 0) {
    echo "<h2 style='color:red;text-align:center;'>❌ No questions added!</h2>";
    exit();
}


// ✅ CHECK AGAIN (security)
$check = $conn->query("
    SELECT * FROM results 
    WHERE user_email='$user_email' AND exam_id='$exam_id'
");


if ($check->num_rows > 0) {
    echo "<script>
        alert('❌ You already submitted this exam!');
        window.location.href = '../frontend/student_dashboard.php';
    </script>";
    exit();
}

$exam_id = $_GET['exam_id'] ?? '';


// Fetch questions
$q = $conn->query("SELECT * FROM questions WHERE exam_id='$exam_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam</title>

    <style>
        body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 20px;

    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #e6f7ff;
}

/* Container */
.container {
    max-width: 900px;
    margin: auto;
    animation: fadeIn 1s ease;
}

/* Heading */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* Timer (animated glow) */
.timer {
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
    color: white;
    padding: 12px;
    text-align: center;
    font-size: 18px;
    border-radius: 10px;
    margin-bottom: 20px;

    box-shadow: 0 0 15px rgba(255, 75, 43, 0.6);
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 10px rgba(255, 75, 43, 0.5); }
    50% { box-shadow: 0 0 25px rgba(255, 75, 43, 1); }
    100% { box-shadow: 0 0 10px rgba(255, 75, 43, 0.5); }
}

/* Question Card (glass effect) */
.question-card {
    background: rgba(0, 20, 50, 0.6);
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 15px;

    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 200, 255, 0.2);

    box-shadow: 0 5px 20px rgba(0, 150, 255, 0.2);
    transition: 0.3s;

    animation: slideUp 0.6s ease;
}

/* Hover effect */
.question-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 20px rgba(0, 200, 255, 0.5);
}

/* Question text */
.question {
    font-weight: bold;
    margin-bottom: 10px;
}

/* Options */
.option {
    margin: 8px 0;
    padding: 8px;
    border-radius: 8px;
    transition: 0.3s;
}

/* Radio + label styling */
.option input {
    margin-right: 8px;
}

/* Hover effect on options */
.option:hover {
    background: rgba(0, 200, 255, 0.15);
    cursor: pointer;
}

/* Selected option highlight */
.option input:checked + label {
    color: #00e5ff;
    font-weight: bold;
}

/* Submit button */
button {
    width: 100%;
    padding: 14px;
    margin-top: 10px;

    border: none;
    border-radius: 10px;

    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;

    transition: 0.3s;
}

/* Button hover */
button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #00e5ff;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.option label {
    cursor: pointer;
    display: block;
}
.question-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:20px;
}

.question-text{
    font-size:20px;
    font-weight:bold;
    width:80%;
    line-height:1.5;
}

.marks{
    color:yellow;
    font-size:22px;
    font-weight:bold;
    white-space:nowrap;
}
</style>
       
</head>

<body>

<div class="container">

<h2>📝 Online Exam</h2>

<div class="timer">
    Time Left: <span id="time">10:00</span>
</div>

<form id="examForm" action="../backend/submit_exam.php" method="POST">

<input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($exam_id); ?>">

<input type="hidden" name="user_email" value="<?php echo $_SESSION['email']; ?>">
<?php 
$i = 1;
while($row = $q->fetch_assoc()) { 
?>

<div class="question-card">

    <!-- Question Row -->
    <div class="question-header">

        <!-- Left Side -->
        <div class="question-text">
            <b>Q<?php echo $i; ?>:</b>
            <?php echo $row['question']; ?>
        </div>

        <!-- Right Side -->
        <div class="marks">
            <?php echo $row['marks']; ?> Marks
        </div>

    </div>

    <br>

    <div class="option">
        <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="1" required>
        <?php echo $row['option1']; ?>
    </div>

    <div class="option">
        <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="2" required>
        <?php echo $row['option2']; ?>
    </div>

    <div class="option">
        <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="3" required>
        <?php echo $row['option3']; ?>
    </div>

    <div class="option">
        <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="4" required>
        <?php echo $row['option4']; ?>
    </div>

</div>
<?php $i++; } ?>

<script>
document.addEventListener("contextmenu", e => e.preventDefault());
document.addEventListener("copy", e => e.preventDefault());
document.addEventListener("cut", e => e.preventDefault());
document.addEventListener("paste", e => e.preventDefault());
</script>

<script>
let warning = 0;
let isSubmitting = false;

document.getElementById("examForm").addEventListener("submit", function () {
    isSubmitting = true;
});

document.addEventListener("visibilitychange", function () {

    // ✅ Ignore if submitting
    if (isSubmitting) return;

    if (document.hidden) {
        warning++;

        alert("⚠ Do not switch tabs!");

        if (warning >= 3) {
            alert("❌ Exam auto submitted!");
            document.getElementById("examForm").submit();
        }
    }
});

</script>

<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<script>
document.documentElement.requestFullscreen();
</script>
<button type="submit">Submit Exam</button>

</form>
</form>

</div>

<!-- ⏱️ TIMER SCRIPT -->
<script>
let time = 600; // 10 minutes (600 sec)

function startTimer() {
    let timer = document.getElementById("time");

    let interval = setInterval(() => {
        let minutes = Math.floor(time / 60);
        let seconds = time % 60;

        seconds = seconds < 10 ? "0" + seconds : seconds;

        timer.innerHTML = minutes + ":" + seconds;

        time--;

        if (time < 0) {
            clearInterval(interval);
            alert("⏰ Time's up! Auto submitting...");
            document.getElementById("examForm").submit();
        }
    }, 1000);
}

startTimer();
</script>

<p id="timer" style="
    background: black;
    padding: 10px;
    border-radius: 10px;
    display: inline-block;
    color: #00e5ff;
    box-shadow: 0 0 10px #00e5ff;
"></p>

</body>
</html>