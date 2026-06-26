<?php

session_start();


include "connection.php";



if(!isset($_SESSION['member_id'])){


header("Location: login.php");

}



$id=$_SESSION['member_id'];



$query="SELECT * FROM members 
WHERE id='$id'";


$result=mysqli_query($conn,$query);



$member=mysqli_fetch_assoc($result);



?>



<!DOCTYPE html>
<html>

<head>

<title>Member Dashboard</title>

<link rel="stylesheet" href="style.css">


</head>


<body>



<div class="sidebar">


<h2>SACCOS</h2>


<a href="#">Dashboard</a>

<a href="#">My Profile</a>

<a href="saving.php" >Savings</a>

<a href="#">Loans</a>

<a href="logout.php">Logout</a>


</div>




<div class="main">


<h1>
Welcome 
<?php echo $member['fullname']; ?>
</h1>



<div class="cards">


<div class="card">

<h3>Name</h3>

<p>
<?php echo $member['fullname']; ?>
</p>

</div>



<div class="card">

<h3>Username</h3>

<p>
<?php echo $member['username']; ?>
</p>

</div>




<div class="card">

<h3>Phone</h3>

<p>
<?php echo $member['phone']; ?>
</p>

</div>



<div class="card">

<h3>Email</h3>

<p>
<?php echo $member['email']; ?>
</p>

</div>




<div class="card">

<h3>Gender</h3>

<p>
<?php echo $member['gender']; ?>
</p>

</div>




<div class="card">

<h3>Address</h3>

<p>
<?php echo $member['address']; ?>
</p>

</div>


</div>


</div>



</body>

</html>