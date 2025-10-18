<?php
session_start();
include "../db.php";

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "admin") {
    header("Location: ../login.php");
    exit();
}

if(isset($_POST["submit"])){
    $image = $_FILES["image"]["name"];
    $tem_location = $_FILES["image"]["tmp_name"];
    $tar_location = "../image/";
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $price = mysqli_real_escape_string($conn, $_POST["price"]);
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    
    $sql = "INSERT INTO menu_items (image, name, price, category) VALUES ('$image', '$name', '$price', '$category')";
    $result = mysqli_query($conn, $sql);
    
    if(!$result){
        echo "Error: " . mysqli_error($conn);
    } else {
        move_uploaded_file($tem_location, $tar_location . $image);
        echo "<h1 style='margin-left:350px; margin-top: 18px'>Item added successfully</h1>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu Items</title>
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
        .main form{
            background-color: lightcyan;
            padding:30px;
            margin-right: 20px;
            text-align: center;
        }
        .main input{
            margin-left: 450px;
            margin-top: 10px;
            padding: 20px;
            border: 2px solid blue;
            display: block;
        }
        .submitbtn{
            background-color: blue;
            color: white;
        }
    </style>
</head>
<body>
<div class="header">
   <a href="../logout.php">Log Out</a>
</div>
<div class="sidebar">
    <a href="admin_dashboard.php">Admin Dashboard</a>
    <a href="admin_items.php">Add Menu Items</a>
    <a href="view_items.php">View Menu Items</a>
    <a href="view_order_items.php">View Orders</a>
</div>
<div class="main">
  <form action="admin_items.php" method="post" enctype="multipart/form-data">
    Upload item Image: <input type="file" name="image" required>
    Enter item Name: <input type="text" name="name" required>
    Enter item Price: <input type="number" name="price" step="0.01" required>
    Enter item Category: <input type="text" name="category" required>
    <input class="submitbtn" type="submit" name="submit" value="Add Item">
  </form>
</div>
</body>
</html>