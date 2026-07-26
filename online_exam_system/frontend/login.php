<!DOCTYPE html>
<html>
<head>
    <title>Login - Online Exam System</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>

<div class="container">
    <h2>Login</h2>
    <?php if(isset($_GET['error'])) { ?>

    <div class="error-box">
        <?php 
            if($_GET['error'] == 'user_not_found') {
                echo "❌ User not found";
            } elseif($_GET['error'] == 'wrong_password') {
                echo "❌ Wrong password";
            }
        ?>
    </div>

<?php } ?>
<?php if(isset($_GET['success'])) { ?>
    <div class="success-box">
        ✅ Registration Successful! Please login
    </div>
<?php } ?>

    <form action="../backend/login.php" method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
        </select>

        <button type="submit">Login</button>

        <p>Don't have an account? 
            <a href="register.php">Register here</a>
        </p>
    </form>
</div>

</body>
</html>
