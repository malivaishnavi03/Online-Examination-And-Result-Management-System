<?php
session_start();
include "config.php";

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

$sql = "SELECT * FROM users WHERE email='$email' AND role='$role'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

if (
    password_verify($password, $user['password']) ||
    $password == $user['password']
){
        // ✅ Store session
        $_SESSION['user'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];

        // ✅ Redirect based on role (NO JS)
        if ($role == 'student') {
            header("Location: ../frontend/student_dashboard.php");
        } elseif ($role == 'teacher') {
            header("Location: ../frontend/teacher_dashboard.php");
        } else {
            header("Location: ../frontend/admin_dashboard.php");
        }
        exit();

    } else {
        // ❌ Wrong password
        header("Location: ../frontend/login.php?error=wrong_password");
        exit();
    }

} else {
    // ❌ User not found
    header("Location: ../frontend/login.php?error=user_not_found");
    exit();
}
?>
<script>
setTimeout(() => {
    let box = document.querySelector('.error-box');
    if(box) box.style.display = 'none';
}, 3000);
</script>