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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>

 <style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;

    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);

    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
h2{
    color: #ccc;
}

/* Card */
.card {
    width: 420px;
    padding: 30px;
    border-radius: 20px;

    background: rgba(0, 20, 50, 0.7);
    backdrop-filter: blur(12px);

    box-shadow: 0 0 30px rgba(0,150,255,0.3);
    border: 1px solid rgba(0,200,255,0.2);

    text-align: center;
}

/* Title */
.card h2 {
    color: #00e5ff;
    margin-bottom: 25px;
}

/* Grid Layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

/* Full width */
.full {
    grid-column: span 2;
}

/* Input */
input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;

    background: rgba(255,255,255,0.1);
    color: white;

    outline: none;
    transition: 0.3s;
}

input::placeholder {
    color: #bbb;
}

/* Focus */
input:focus {
    box-shadow: 0 0 10px #00e5ff;
    border: 1px solid #00e5ff;
}

/* Button */
button {
    width: 100%;
    padding: 14px;
    margin-top: 15px;

    border: none;
    border-radius: 10px;

    background: linear-gradient(45deg,#00c6ff,#0072ff);
    color: white;

    font-size: 16px;
    font-weight: bold;
    cursor: pointer;

    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #00e5ff;
}

/* Back */
.back {
    margin-top: 15px;
    display: inline-block;
    color: #ccc;
    text-decoration: none;
}

.back:hover {
    color: #00e5ff;
}
</style>
</head>

<body>

<div class="profile-card">

<h2>👨‍🏫 Update Profile</h2>

<form action="../backend/update_profile.php" method="POST">

    <input type="hidden" name="email" value="<?php echo $teacher['email']; ?>">

    <input type="text" name="name" 
        value="<?php echo htmlspecialchars($teacher['name']); ?>" required>

    <input type="text" name="contact" 
        value="<?php echo htmlspecialchars($teacher['contact']); ?>">

    <!-- ✅ ADD THIS -->
    <input type="password" name="current_password" 
        placeholder="Enter Current Password" required>

    <!-- ✅ NEW PASSWORD -->
    <input type="password" name="new_password" 
        placeholder="New Password (optional)">

    <button type="submit">Update Profile</button>

</form>
<a href="teacher_dashboard.php" class="back-btn" style="color: #ccc;">⬅ Back to Dashboard</a>

</div>

</body>
</html>