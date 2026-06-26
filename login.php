<?php

session_start();

include "connection.php";


$message="";


if(isset($_POST['login'])){


$username = $_POST['username'];

$password = $_POST['password'];



$query = "SELECT * FROM members 
WHERE username='$username'
AND password='$password'";


$result = mysqli_query($conn,$query);



if(mysqli_num_rows($result)>0){


$data=mysqli_fetch_assoc($result);



$_SESSION['member_id']=$data['id'];



header("Location: member.php");


}else{


$message="Invalid Username or Password";


}


}

?>



<!DOCTYPE html>
<html>

<head>

<title>Member Login</title>

<link rel="stylesheet" href="style.css">

</head>


<body>



<div class="login-box">


<h2>SACCOS MEMBER LOGIN</h2>



<?php echo $message; ?>



<form method="POST">


<input type="text" 
name="username"
placeholder="Enter Username"
required>


<input type="password"
name="password"
placeholder="Enter Password"
required>



<button name="login">
LOGIN
</button>


</form>


</div>


</body>

</html>