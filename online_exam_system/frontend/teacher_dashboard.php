
<?php
session_start();
include '../backend/config.php';

// ✅ Check login
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$email = $_SESSION['email'];

// ✅ Fetch teacher data
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$teacher = $result->fetch_assoc();

// ✅ Fetch ONLY teacher exams
$exam_result = $conn->query("
    SELECT * FROM exams 
    WHERE teacher_email='$email'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <style>
     body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;

    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #e6f7ff;
}

/* Sidebar */
.sidebar {
    position: fixed;   /* ⭐ IMPORTANT */
    top: 0;
    left: 0;
    
    width: 250px;
    height: 100vh;
    padding: 20px;
    
    background: rgba(0, 20, 50, 0.8);
    backdrop-filter: blur(10px);

    border-right: 1px solid rgba(0, 200, 255, 0.2);
    box-shadow: 0 0 20px rgba(0, 150, 255, 0.2);

    animation: slideIn 0.6s ease;
}

.sidebar h2 {
    margin-bottom: 30px;
    text-align: center;
}

/* Sidebar links */
.sidebar a {
    display: block;
    color: #cfefff;
    text-decoration: none;
    margin: 15px 0;
    font-size: 16px;

    padding: 10px;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(0, 200, 255, 0.2);
    transform: translateX(5px);
}

/* Main Content */
.main {
    margin-left: 270px;   /* same as sidebar width */
    padding: 30px;

    height: 100vh;
    overflow-y: auto;     /* scroll only content */
}
.main {
    scroll-behavior: smooth;
}
/* Table Styling */
table {
    border-collapse: collapse;
    width: 80%;
    margin-top: 20px;

    background: rgba(0, 20, 50, 0.6);
    backdrop-filter: blur(10px);

    border-radius: 10px;
    overflow: hidden;

    box-shadow: 0 5px 20px rgba(0, 150, 255, 0.2);
}

th, td {
    padding: 12px;
    text-align: center;
}

/* Table header */
th {
    background: rgba(0, 200, 255, 0.2);
    color: #00e5ff;
}

/* Table rows */
tr {
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* Hover effect */
tr:hover {
    background: rgba(0, 200, 255, 0.1);
}

/* Buttons */
.btn {
    padding: 6px 12px;
    text-decoration: none;
    color: white;
    border-radius: 6px;
    font-size: 14px;

    transition: 0.3s;
}

/* Delete button */
.delete {
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
}

.delete:hover {
    box-shadow: 0 0 10px #ff4b2b;
}

/* Publish button */
.publish {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
}

.publish:hover {
    box-shadow: 0 0 10px #00e5ff;
}

/* Animations */
@keyframes slideIn {
    from { transform: translateX(-100%); }
    to { transform: translateX(0); }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
/* Common button style */
.btn {
    padding: 6px 14px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-size: 14px;
    display: inline-block;

    transition: 0.3s;
    position: relative;
    overflow: hidden;
}

/* Delete button (red glow) */
.delete {
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
}

.delete:hover {
    transform: scale(1.08);
    box-shadow: 0 0 12px #ff4b2b;
}

/* Update button (blue glow) */
.update {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
}

.update:hover {
    transform: scale(1.08);
    box-shadow: 0 0 12px #00e5ff;
}

/* Click animation */
.btn:active {
    transform: scale(0.95);
}
.profile-box {
    background: rgba(0, 20, 50, 0.6);
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 12px;

    border: 1px solid rgba(0, 200, 255, 0.2);
    box-shadow: 0 5px 15px rgba(0,150,255,0.2);

    text-align: left;
}

.profile-box h3 {
    margin: 0;
    color: #00e5ff;
}

.profile-box p {
    margin: 5px 0;
    font-size: 14px;
}
form {
    max-width: 400px;
    margin: auto;
    padding: 20px;

    background: rgba(0,20,50,0.6);
    border-radius: 15px;

    backdrop-filter: blur(10px);
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;

    border-radius: 8px;
    border: none;

    background: rgba(255,255,255,0.1);
    color: white;
}

button {
    width: 100%;
    padding: 12px;

    background: linear-gradient(45deg,#00c6ff,#0072ff);
    color: white;
    border: none;
    border-radius: 8px;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

    <!-- Teacher Profile -->
    <div class="profile-box">
        <h3>👨‍🏫 <?php echo htmlspecialchars($teacher['name']); ?></h3>

        <p><strong>📧 Email:</strong> <?php echo htmlspecialchars($teacher['email']); ?></p>
        <p><strong>📞 Contact:</strong> <?php echo htmlspecialchars($teacher['contact'] ?? 'N/A'); ?></p>
    </div>

    <a href="teacher_dashboard.php">🏠 Dashboard</a>
    <a href="create_exam.php">📝 Create Exam</a>
<a href="teacher_dashboard.php?page=result">📊 Results</a>     <a href="../backend/logout.php">🚪 Logout</a>
    <a href="teacher_profile.php">⚙️ Settings</a>
</div>
<!-- Main Content -->
<div class="main">

<?php
$page = $_GET['page'] ?? 'home';

// ✅ SHOW RESULT PAGE
if ($page == 'result') {
    include 'result_content.php';
} else {
?>

<h1>Welcome to Teacher Dashboard..!</h1>

<h2>Created Exams</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Exam ID</th>
    <th>Exam Name</th>
    <th>Subject</th>
    <th>Status</th>
    <th>Action</th>
    <th>Update</th>
</tr>

<?php
if ($exam_result && $exam_result->num_rows > 0) {

    while($row = $exam_result->fetch_assoc()) {
?>
    <tr>
        <td><?php echo $row['exam_id']; ?></td>
        <td><?php echo $row['exam_title']; ?></td>
        <td><?php echo $row['subject']; ?></td>
        <td><?php echo $row['status']; ?></td>

        <td>
            <a class="btn delete"
               href="../backend/delete_exam.php?id=<?php echo $row['exam_id']; ?>"
               onclick="return confirm('Are you sure?');">
               🗑 Delete
            </a>
        </td>

        <td>
            <a class="btn update"
               href="edit_exam.php?id=<?php echo $row['exam_id']; ?>">
               ✏ Update
            </a>
        </td>
    </tr>
<?php
    }

} else {
?>
    <tr>
        <td colspan="6">No Exams Created</td>
    </tr>
<?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>