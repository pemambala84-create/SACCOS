<?php

include("connection.php");

$message = "";

if(isset($_POST['register']))
{

$fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
$username = mysqli_real_escape_string($conn,$_POST['username']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];

$check = mysqli_query(
$conn,
"SELECT * FROM members WHERE email='$email'"
);

if(mysqli_num_rows($check) > 0)
{
$message = "Email already exists!";
}
else
{

$hashed_password =
password_hash($password,PASSWORD_DEFAULT);

$sql = "INSERT INTO members
(
fullname,
username,
email,
password
)

VALUES
(
'$fullname',
'$username',
'$email',
'$hashed_password'
)";

if(mysqli_query($conn,$sql))
{
$message = "Registration Successful!";
}
else
{
$message = "Registration Failed!";
}

}

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(
135deg,
#0f4c81,
#00b894
);
}

.container{
width:450px;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 0 20px rgba(0,0,0,.3);
}

h2{
text-align:center;
margin-bottom:20px;
color:#0f4c81;
}

input{
width:100%;
padding:12px;
margin-top:12px;
border:1px solid #ccc;
border-radius:6px;
}

button{
width:100%;
padding:12px;
margin-top:15px;
background:#0f4c81;
border:none;
color:white;
font-size:16px;
cursor:pointer;
border-radius:6px;
}

button:hover{
background:#1565c0;
}

.message{
margin-top:15px;
text-align:center;
font-weight:bold;
color:green;
}

.login-link{
text-align:center;
margin-top:15px;
}

.login-link a{
text-decoration:none;
color:#0f4c81;
font-weight:bold;
}

</style>

</head>

<body>

<div class="main">


  <div class="register-container">


<div class="top-dashboard">

<a href="dashboard.php">
🏠 Dashboard
</a>

</div>


<div class="register-card">

<h2>Create Account</h2>

<!-- form yako hapa -->

</div>


</div>  <!-- TOP NAVBAR -->




<div class="container">


<form method="POST" onsubmit="return validateForm()">

<input
type="text"
name="fullname"
id="fullname"
placeholder="Full Name"
required>

<input
type="text"
name="username"
id="username"
placeholder="Username"
required>

<input
type="email"
name="email"
id="email"
placeholder="Email"
required>

<input
type="password"
name="password"
id="password"
placeholder="Password"
required>

<button
type="submit"
name="register">
Register
</button>

</form>

<div class="message">
<?php echo $message; ?>
</div>

<div class="login-link">

Already have an account?

<a href="login.php">
Login
</a>

</div>

</div>

<script>

function validateForm()
{

let password =
document.getElementById("password").value;

if(password.length < 6)
{
alert(
"Password must be at least 6 characters"
);

return false;
}

return true;

}

</script>

</body>
</html>