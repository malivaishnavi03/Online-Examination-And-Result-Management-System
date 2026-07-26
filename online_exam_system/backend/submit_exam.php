<?php
session_start();
include 'config.php';

// ✅ Check login
if (!isset($_SESSION['email'])) {
    header("Location: ../frontend/login.html");
    exit();
}

// ✅ Get data
$user_email = $_SESSION['email'];
$exam_id = $_POST['exam_id'] ?? '';
$answers = $_POST['answers'] ?? [];

if (empty($exam_id)) {
    die("❌ Exam ID missing!");
}

// ✅ Check already attempted
$check = $conn->query("
    SELECT * FROM results 
    WHERE user_email='$user_email' AND exam_id='$exam_id'
");

if ($check->num_rows > 0) {
    echo "<h2>⚠️ You already attempted this exam!</h2>";
    exit();
}

// ✅ Get exam title
$examQuery = $conn->query("SELECT exam_title FROM exams WHERE exam_id='$exam_id'");
$examRow = $examQuery->fetch_assoc();
$exam_title = $examRow['exam_title'] ?? 'Unknown Exam';

// ✅ Calculate score
$score = 0;
$total = 0;

$questions = $conn->query("SELECT * FROM questions WHERE exam_id='$exam_id'");

while($q = $questions->fetch_assoc()){

    $question_id = $q['question_id'];
    $correct_answer = $q['correct_answer'];
    $marks = $q['marks'];   // ✅ ADD THIS

    $total += $marks;       // ✅ total marks

    if (isset($answers[$question_id]) && $answers[$question_id] == $correct_answer) {
        $score += $marks;   // ✅ add marks instead of +1
    }
}
// ✅ Percentage
$percentage = ($total > 0) ? ($score / $total) * 100 : 0;
$status = ($percentage >= 40) ? "Pass" : "Fail";

// ✅ Save result
$conn->query("INSERT INTO results (user_email, exam_id, exam_title, score, total) 
VALUES ('$user_email', '$exam_id', '$exam_title', '$score', '$total')");

// ✅ Show result
//echo "<h2>Your Score: $score / $total</h2>";
//echo "<h3>Percentage: " . round($percentage,2) . "%</h3>";
//echo "<h3>Status: $status</h3>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;

            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
        }

        .result-box {
            background: rgba(0, 20, 50, 0.6);
            padding: 40px;
            border-radius: 20px;
            text-align: center;

            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 200, 255, 0.2);

            box-shadow: 0 0 25px rgba(0, 150, 255, 0.3);
            animation: zoomIn 0.7s ease;
        }

        h1 {
            color: #00e5ff;
        }

        .score {
            font-size: 50px;
            font-weight: bold;
            margin: 20px 0;
            color: #00e5ff;

            text-shadow: 0 0 15px #00e5ff;
        }

        .percentage {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .status {
            font-size: 26px;
            font-weight: bold;
        }

        .pass {
            color: #00ff99;
        }

        .fail {
            color: #ff4d4d;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;

            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;

            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: white;

            transition: 0.3s;
        }

        a:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px #00e5ff;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.6);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<div class="result-box">

    <h1>🎉 Exam Submitted!</h1>

    <h2><?php echo $user_email; ?></h2>

    <p><strong>📘 Exam:</strong> <?php echo $exam_title; ?></p>

    <div class="score"><?php echo "$score / $total"; ?></div>

    <p class="status">
        📊 Percentage: <?php echo round($percentage,2); ?>%
    </p>

    <p class="status"><?php echo $status; ?></p>

    <a href="../frontend/student_dashboard.php">🏠 Back to Dashboard</a>

</div>

</body>
</html>