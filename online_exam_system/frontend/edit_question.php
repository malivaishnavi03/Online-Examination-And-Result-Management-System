<?php
include '../backend/config.php';

if (!isset($_GET['id'])) {
    echo "Invalid Access!";
    exit();
}

$id = $_GET['id'];

// Fetch question
$result = $conn->query("SELECT * FROM questions WHERE question_id='$id'");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Edit Question</title>
     <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 5px rgba(102,126,234,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a67d8;
        }

        .back {
            text-align: center;
            margin-top: 10px;
        }

        .back a {
            text-decoration: none;
            color: #667eea;
            font-size: 14px;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
  
</head>

<body>

<div class="container">

<h2>✏ Edit Question</h2>

<form action="../backend/update_question.php" method="POST">

<form action="../backend/update_question.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['question_id']; ?>">
<input type="hidden" name="exam_id" value="<?php echo $row['exam_id']; ?>">

<input type="text" name="question" value="<?php echo htmlspecialchars($row['question']); ?>" required><br><br>
<input type="text" name="option1" value="<?php echo htmlspecialchars($row['option1']); ?>" required><br>
<input type="text" name="option2" value="<?php echo htmlspecialchars($row['option2']); ?>" required><br>
<input type="text" name="option3" value="<?php echo htmlspecialchars($row['option3']); ?>" required><br>
<input type="text" name="option4" value="<?php echo htmlspecialchars($row['option4']); ?>" required><br><br>

<input type="text" name="correct_answer" value="<?php echo htmlspecialchars($row['correct_answer']); ?>" required><br><br>

<button type="submit">Update Question</button>
<br>


</form>

</body>
</html>