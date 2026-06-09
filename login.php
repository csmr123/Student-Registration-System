<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($query)>0){
        $_SESSION['user']=$username;
        header("Location: dashboard.php");
    }else{
        echo "Invalid Login";
    }
    
}
?>

<!DOCTYPE html>
<html>
<body bgcolor="orange">
<head>
   
<title>Student Registration</title>
<link rel="stylesheet" href="style.css">
</head>
    <u><font color="blue" font size="5" face="verdana"><center><h2> UNITED REPUBLIC OF TANZANIA  </h2></center></font></u>
 <font color="blue" font size="4"><center><h3>Ndeki Secondary School Student Registration System </h3></center></font>

   <div class="container">
   <center><h4>Provide Your Credentials Below</h4><center>

<form method="POST">

<input type="text"
name="username"
placeholder="Username" required>

<input type="password"
name="password"
placeholder="Password" required>

<button name="login">Login</button>

</form>
</div>
<div style ="position: fixed; bottom:0; width:100%; background:black; color:white;">
<marquee>    welcome to Ndeki sec School Registration System  !!      </marquee>
<div class="moving-text"> !!Welcome to Ndeki Secondary SChool Students Registration System!!</div>
<link rel="stylesheet" href="page_view.css">

</body>
</html>
