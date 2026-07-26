<?php
include '../backend/config.php';

// Fetch all users
$result = $conn->query("SELECT name,email,role FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body{
    font-family:Poppins,sans-serif;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    padding:30px;
}

/* Container */
.container{
    max-width:900px;
    margin:auto;

    background:rgba(0,20,50,0.6);
    padding:25px;
    border-radius:15px;

    backdrop-filter:blur(10px);

    border:1px solid rgba(0,200,255,0.2);

    box-shadow:0 5px 20px rgba(0,150,255,0.2);
}

/* Heading */
h2{
    text-align:center;
    color:#00e5ff;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

/* Table heading */
th{
    background:#203a43;
    color:#00e5ff;
    padding:15px;
}

/* Table data */
td{
    padding:15px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

/* Row hover */
tr:hover{
    background:rgba(0,200,255,0.1);
    transition:0.3s;
}

</style>

</head>
<body>

<div class="container">

<h2>Users List</h2>

<table>

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['role']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>