<?php
include 'config.php';

$email = $_POST['email'];
$name = $_POST['name'];
$contact = $_POST['contact'];

$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];

// Get user
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();


// Verify old password
if (
    !password_verify($current_password, $user['password']) &&
    $current_password != $user['password']
) {
    echo "<script>
        alert('❌ Incorrect current password!');
        window.history.back();
    </script>";

    exit();
}

// If new password entered
if (!empty($new_password)) {

    // HASH PASSWORD
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $sql = "UPDATE users 
            SET name='$name',
                contact='$contact',
                password='$hashed_password'
            WHERE email='$email'";

} else {

    $sql = "UPDATE users 
            SET name='$name',
                contact='$contact'
            WHERE email='$email'";
}

// Execute update
if ($conn->query($sql)) {

    echo "<script>
    alert('✅ Profile updated successfully!');
    window.location.href='../frontend/teacher_dashboard.php';
    </script>";

} else {

    echo "Update Failed";
}
?>