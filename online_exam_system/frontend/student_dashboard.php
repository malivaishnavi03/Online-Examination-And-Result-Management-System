<?php
session_start();
include '../backend/config.php';
date_default_timezone_set('Asia/Kolkata');
$current_time = date("Y-m-d H:i:s");
// ✅ Check login
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
$current_time = date("Y-m-d H:i:s");

$sql = "SELECT * FROM exams WHERE status='published'";
$exam_result = $conn->query($sql);
    

// ✅ Get logged-in email
$email = $_SESSION['email'];

$exam_result = $conn->query($sql);

// ✅ Fetch student data from DB
$user_result = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($user_result && $user_result->num_rows > 0) {
    $student = $user_result->fetch_assoc();
} else {
    echo "Student not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <meta http-equiv="refresh" content="30">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="profile-box">

    <h3>👤 <?php echo htmlspecialchars($student['name']); ?></h3>

    <p><strong>🎓 Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
    <p><strong>📚 Year:</strong> <?php echo htmlspecialchars($student['year']); ?></p>
    <p><strong>🆔 PRN:</strong> <?php echo htmlspecialchars($student['prn']); ?></p>
    <p><strong>🔢 Roll No:</strong> <?php echo htmlspecialchars($student['roll_no']); ?></p>

</div>

<a href="student_dashboard.php">🏠 Dashboard</a>

    
<a href="student_dashboard.php?page=result">📊 Results</a>    <a href="../backend/logout.php">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content">

<?php
$page = $_GET['page'] ?? 'home';

if ($page == 'result') {
    include 'result_content.php';
} else {
?>

<h1>Welcome to Student Dashboard 👋</h1>
<p>Select exam to start</p>

<h2>Available Exams</h2>

  <?php if($exam_result->num_rows > 0){ ?>

    <?php while($row = $exam_result->fetch_assoc()){ ?>

    <div class="exam-card">
        <h3><?php echo $row['exam_title']; ?></h3>
        <p>Subject: <?php echo $row['subject']; ?></p>
        

     <p>Start: <?php echo $row['start_time']; ?></p>
<p>End: <?php echo $row['end_time']; ?></p>

<?php
date_default_timezone_set('Asia/Kolkata'); // ensure timezone

$current = time(); // 🔥 always latest time
$start = strtotime($row['start_time']);
$end = strtotime($row['end_time']);
?>

        <?php if($current < $start){ ?>
            <button disabled style="background: gray;">Not Started</button>

        <?php } elseif($current > $end){ ?>
            <button disabled style="background: red;">Exam Ended</button>

        <?php } else { ?>
            <a href="exam.php?exam_id=<?php echo $row['exam_id']; ?>">
                <button>Start Exam</button>
            </a>
        <?php } ?>

    </div>

    <?php } ?>

<?php } else { ?>
    <p>No exams available</p>
<?php } ?>

<?php } ?> 
</div>

</body>
</html>