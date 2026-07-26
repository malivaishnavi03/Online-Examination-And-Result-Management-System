<?php
include('../backend/config.php');

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM exams WHERE exam_id=$id");
$data = $result->fetch_assoc();
if(isset($_POST['update'])){

    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $status = $_POST['status'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $update = $conn->query("UPDATE exams SET 
        exam_title='$title',
        subject='$subject',
        status='$status',
        start_time='$start_time',
        end_time='$end_time'
        WHERE exam_id=$id
    ");

    if($update){
        echo "<script>alert('✅ Exam Updated Successfully'); window.location='teacher_dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Update Exam</title>
</head>
<body>

<!--Update Existing or published exam -->
<h2>Update Exam</h2>

<form method="POST">
    Title: <input type="text" name="title" value="<?php echo $data['exam_title']; ?>"><br><br>
    Subject: <input type="text" name="subject" value="<?php echo $data['subject']; ?>"><br><br>
    Status:
    <select name="status" >
    <option value="unpublished" <?php if($data['status']=='unpublished') echo 'selected'; ?>>unpublished</option>
    <option value="published" <?php if($data['status']=='published') echo 'selected'; ?>>Publish</option>
    </select>
    <br><br>
    Start Time: 
    <input type="datetime-local" name="start_time" 
    value="<?php echo date('Y-m-d\TH:i', strtotime($data['start_time'])); ?>">
    <br><br>

    End Time: 
    <input type="datetime-local" name="end_time" 
    value="<?php echo date('Y-m-d\TH:i', strtotime($data['end_time'])); ?>">
   <br><br>


    <input type="submit" name="update" value="Update">
</form>

<a style=color:#e6f7ff href="add_question.php?exam_id=<?php echo $id; ?>">Add Questions</a>
<hr>
<h3>Questions</h3>

<?php
$q = $conn->query("SELECT * FROM questions WHERE exam_id=$id");

while($row = $q->fetch_assoc()) {
?>
    <div style="margin:10px; padding:15px; border:1px solid #ccc; border-radius:10px;">
        <b>Q:</b> <?php echo htmlspecialchars($row['question']); ?><br>

        <?php echo $row['option1']; ?><br>
        <?php echo $row['option2']; ?><br>
        <?php echo $row['option3']; ?><br>
        <?php echo $row['option4']; ?><br>

        <b>Correct:</b> <?php echo $row['correct_answer']; ?><br><br>

        <!-- ✏️ Edit Button -->
        <a href="edit_question.php?id=<?php echo $row['question_id']; ?>" class="btn-add">
            ✏️ Edit
        </a>
   
    </div>
    
<?php } ?>
<a href="publish_exam.php?id=<?php echo $id; ?>">
    <button>Publish Exam</button>
</a>

</body>
</html>

<?php
if(isset($_POST['update'])) {
    $title = $_POST['title'];
    $subject = $_POST['subject'];

    $status = $_POST['status'];

    $conn->query("UPDATE exams SET 
    exam_title='$title', 
    subject='$subject', 
    status='$status'
    WHERE exam_id=$id");
}
?>
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 30px;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #e6f7ff;
}

/* Container */
.container {
    max-width: 600px;
    margin: auto;
    background: rgba(0, 20, 50, 0.6);
    padding: 30px;
    border-radius: 15px;

    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 200, 255, 0.2);
    box-shadow: 0 5px 25px rgba(0,150,255,0.3);

    animation: fadeIn 0.6s ease;
}

/* Heading */
h2 {
    text-align: center;
    color: #00e5ff;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;

    border-radius: 8px;
    border: none;

    background: rgba(255,255,255,0.1);
    color: white;
}

/* Highlight correct answer */
input[name="correct_answer"] {
    border: 1px solid #00e5ff;
    box-shadow: 0 0 10px #00e5ff;
}

/* Button */
button {
    width: 100%;
    padding: 12px;

    border: none;
    border-radius: 8px;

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

/* Note text */
.note {
    font-size: 13px;
    color: #ccc;
    margin-bottom: 10px;
}

/* ============================= */
/* Add Questions Button (FINAL) */
/* ============================= */

.btn-add {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 20px;

    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;

    color: white;
    background: rgba(255,255,255,0.1);

    border: 1px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);

    transition: 0.3s;
    position: relative;
    overflow: hidden;
}

/* Hover */
.btn-add:hover {
    transform: scale(1.08);
    box-shadow: 0 0 15px #00e5ff;
}

/* Click */
.btn-add:active {
    transform: scale(0.95);
}

/* Shine effect */
.btn-add::after {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;

    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: 0.5s;
}

.btn-add:hover::after {
    left: 100%;
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.btn-add {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
}
select {
    background: #1e2a38;   /* dark background */
    color: #ffffff;        /* white text */
    border: 1px solid #00e5ff;
}
select option {
    background: #1e2a38;   /* dark background */
    color: #ffffff;        /* white text */
}
select option:checked {
    background: #00c6ff;
    color: #000;
}
</style>