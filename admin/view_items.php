<?php
session_start();
include "../db.php";

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "admin") {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM menu_items";
$result = mysqli_query($conn, $sql);
if(!$result){
    echo "Error: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Menu Items</title>
    <style type="text/css">
        *{
           padding: 0;
           margin: 0; 
           overflow-x: hidden;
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
        .main table{
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }
        .main th{
            background-color: blue;
            color: white;
        }
        .main th, td{
            padding:10px ;
        }
        .main tr:nth-child(odd){
            background-color: lightgray;
        }
        .main tr:nth-child(even){
            background-color: gray;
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
  <table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Item Name</th>
        <th>Item Price</th>
        <th>Item Category</th>
    </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><img style="width:100px" src="../image/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"></td>
            <td><?php echo $row['name']; ?></td>
            <td>$<?php echo $row['price']; ?></td>
            <td><?php echo $row['category']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>