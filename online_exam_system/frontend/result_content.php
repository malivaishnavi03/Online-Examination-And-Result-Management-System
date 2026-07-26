<?php

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];
$role = $_SESSION['role'] ?? 'student';
$filter = $_GET['exam_filter'] ?? '';

// ==========================
// QUERY LOGIC WITH FILTER
// ==========================

if ($role == 'teacher') {

    if (!empty($filter)) {
        // 🔍 Filter by exam
        $stmt = $conn->prepare("
            SELECT results.*, exams.exam_title, users.name, users.prn
            FROM results
            LEFT JOIN exams ON results.exam_id = exams.exam_id
            LEFT JOIN users ON results.user_email = users.email
            WHERE results.exam_id = ?
            ORDER BY results.id DESC
        ");
        $stmt->bind_param("i", $filter);
        $stmt->execute();
        $query = $stmt->get_result();

    } else {
        // 📊 All results
        $query = $conn->query("
            SELECT results.*, exams.exam_title, users.name, users.prn
            FROM results
            LEFT JOIN exams ON results.exam_id = exams.exam_id
            LEFT JOIN users ON results.user_email = users.email
            ORDER BY results.id DESC
        ");
    }

} else {

    // 👨‍🎓 Student → only their results
    $stmt = $conn->prepare("
        SELECT results.*, exams.exam_title, users.name, users.prn
        FROM results
        LEFT JOIN exams ON results.exam_id = exams.exam_id
        LEFT JOIN users ON results.user_email = users.email
        WHERE results.user_email = ?
        ORDER BY results.id DESC
    ");
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $query = $stmt->get_result();
}
?>

<h2>📊 Results</h2>



<br>

<?php if($query && $query->num_rows > 0){ ?>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>PRN</th>
    <th>Email</th>
    <th>Exam</th>
    <th>Score</th>
    <th>Percentage</th>
    <th>Status</th>
</tr>

<?php while($row = $query->fetch_assoc()){ 

    $percentage = ($row['total'] > 0) 
        ? ($row['score'] / $row['total']) * 100 
        : 0;

    $status = ($percentage >= 40) ? "Pass" : "Fail";
?>

<tr>
    <td><?php echo $row['name'] ?? 'N/A'; ?></td>
    <td><?php echo $row['prn'] ?? 'N/A'; ?></td>
    <td><?php echo $row['user_email']; ?></td>
    <td><?php echo $row['exam_title']; ?></td>
    <td><?php echo $row['score']; ?> / <?php echo $row['total']; ?></td>    <td><?php echo round($percentage,2); ?>%</td>
    <td class="<?php echo ($status == 'Pass') ? 'pass' : 'fail'; ?>">
        <?php echo $status; ?>
    </td>
</tr>

<?php } ?>

</table>

<?php } else { ?>
<p>No results found</p>
<?php } ?>