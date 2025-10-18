<?php
session_start();
include "db.php";

// Check if user is logged in and is regular user
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "user") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style type="text/css">
        *{
           padding: 0;
           margin: 0; 
        }
        .header{
        padding: 30px;
        background-color: black;
        color:white;
        text-align: right;
        }
        .header a{
            text-decoration: none;
            color: white;
            padding: 20px;
            background-color: red;
        }
        .sidebar{
            background-color: black;
            position: fixed;
            color: white;
            top: 0;
            height: 100%;
            width: 20%;
            border: 1px solid blue;
            text-align: center;
        }
        .sidebar a{
            text-decoration: none;
            display: inline-block;
            padding: 30px 10px;
            margin: 0;
            width: 100%;
            color: white;
        }
        .sidebar a:hover{
            background-color: blue;
        }
        .main{
            margin-left: 300px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="header">
   <a href="logout.php">Log Out</a>
</div>
<div class="sidebar">
    <a href="user_dashboard.php">User Dashboard</a>
    <a href="view_orders.php">View Orders</a>
</div>
<div class="main">
    <h1>Welcome to User Dashboard</h1>
    <p>
       Lorem, ipsum dolor sit amet consectetur adipisicing elit. 
       Unde non voluptates recusandae sint quod autem. Debitis quidem officia,
       officiis repellat eligendi unde doloremque quaerat asperiores sunt, autem 
       animi, harum illo. 
    </p>
</div>
</body>
</html>