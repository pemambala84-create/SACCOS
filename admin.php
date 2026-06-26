<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - SACCOS</title>

    <style>
        body{
            margin:0;
            font-family: Arial;
            display:flex;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#1e1e2f;
            color:white;
            padding-top:20px;
        }

        .sidebar h2{
            text-align:center;
            margin-bottom:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            padding:12px;
            text-decoration:none;
        }

        .sidebar a:hover{
            background:#343454;
        }

        .main{
            flex:1;
            background:#f4f4f4;
        }

        .topbar{
            background:white;
            padding:15px;
            box-shadow:0px 0px 5px gray;
            display:flex;
            justify-content:space-between;
        }

        .content{
            padding:20px;
        }

        .card{
            background:white;
            padding:20px;
            margin:10px;
            display:inline-block;
            width:200px;
            border-radius:10px;
            box-shadow:0px 0px 5px gray;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>SACCOS</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="members.php">Members</a>
    <a href="contributions.php">Contributions</a>
    <a href="loans.php">Loans</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <div>Welcome, <?php echo $_SESSION['name']; ?></div>
        <div>Admin Panel</div>
    </div>

    <div class="content">

        <h2>Dashboard Overview</h2>

        <?php
        $members = $conn->query("SELECT * FROM members")->num_rows;
        $users = $conn->query("SELECT * FROM users")->num_rows;
        $loans = $conn->query("SELECT * FROM loans")->num_rows;
        ?>

        <div class="card">
            <h3><?php echo $users; ?></h3>
            <p>Users</p>
        </div>

        <div class="card">
            <h3><?php echo $members; ?></h3>
            <p>Members</p>
        </div>

        <div class="card">
            <h3><?php echo $loans; ?></h3>
            <p>Loans</p>
        </div>

    </div>

</div>

</body>
</html>