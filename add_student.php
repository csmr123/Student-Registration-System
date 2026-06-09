<?php
include("db.php");

if(isset($_POST['save'])){

$name=$_POST['fullname'];
$email=$_POST['email'];
$course=$_POST['course'];
$gender=$_POST['gender'];

mysqli_query($conn,
"INSERT INTO students(fullname,email,course,gender)
VALUES('$name','$email','$course','$gender')");

echo "Student Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="POST">

<input type="text"
name="fullname"
placeholder="Full Name" required>

<input type="email"
name="email"
placeholder="Email" required>

<input type="text"
name="course"
placeholder="Course" required>

<select name="gender">
<option>Male</option>
<option>Female</option>
</select>

<button name="save">Save</button>

</form>

</body>
</html>
