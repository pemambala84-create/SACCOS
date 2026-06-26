<?php
session_start();
?>



<!DOCTYPE html>

<html>
<head>
    <title>SACCO Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>


<!-- SIDEBAR -->
<div class="sidebar">

    <h1>SACCO SYSTEM</h1>

    <p class="title">MANAGEMENT SYSTEM</p>

    <a href="dashbord.php">🏠 Dashboard</a>

    <a href="register.php">👤 Registration</a>

    <a href="admin.php">👥 Members</a>

    <a href="login.php">🔐 Login</a>

    <a href="index.php">🏡 Home</a>

    <a href="logout.php">🚪 Logout</a>

</div>




<!-- MAIN CONTENT -->


<div class="main">


    <!-- TOP NAVBAR -->

    <div class="topbar">

        <div>
            ☰
        </div>


        <div class="admin">

            Welcome, Admin

            <button>
                Logout
            </button>

        </div>


    </div>




    <!-- INTRO SECTION -->


    <div class="welcome">


        <div class="text">


            <h2>
                Welcome to
            </h2>


            <h1>
                SACCO SYSTEM
            </h1>


            <p>
                Together we grow, together we succeed.
                Our SACCO is built on trust,
                transparency and teamwork.
            </p>



            <button class="start">
                Let's Grow Together
            </button>


        </div>




        <!-- IMAGE PLACE HOLDER -->
<div class="image-box">

    <div class="overlay"></div>

    <img src="images/sacco.jpg.png" alt="Teamwork">

</div>



    </div>



</div>



</body>
</html>