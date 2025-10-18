<?php
session_start();
include "../db.php";

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "admin") {
    header("Location: ../login.php");
    exit();
}

// Get some stats for the dashboard
$users_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE type='user'");
$users_count = mysqli_fetch_assoc($users_count)['count'];

$items_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM menu_items");
$items_count = mysqli_fetch_assoc($items_count)['count'];

$orders_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");
$orders_count = mysqli_fetch_assoc($orders_count)['count'];

$pending_orders = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status='pending'");
$pending_orders = mysqli_fetch_assoc($pending_orders)['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style type="text/css">
        *{
           padding: 0;
           margin: 0; 
           box-sizing: border-box;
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
            padding: 15px 20px;
            background-color: red;
            border-radius: 5px;
        }
        .header a:hover{
            background-color: darkred;
        }
        .sidebar{
            background-color: #333;
            position: fixed;
            color: white;
            top: 0;
            height: 100%;
            width: 250px;
            text-align: center;
            padding-top: 80px;
        }
        .sidebar a{
            text-decoration: none;
            display: block;
            padding: 20px 10px;
            margin: 5px 0;
            width: 100%;
            color: white;
            border-bottom: 1px solid #444;
        }
        .sidebar a:hover{
            background-color: #007bff;
        }
        .main{
            margin-left: 250px;
            padding: 20px;
        }
        .stats-container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card{
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #007bff;
        }
        .stat-card h3{
            color: #333;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .stat-number{
            font-size: 2.5em;
            font-weight: bold;
            color: #007bff;
        }
        .welcome-section{
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="header">
   <a href="../logout.php">Log Out</a>
</div>

<div class="sidebar">
    <a href="admin_dashbourd.php">Admin Dashboard</a>
    <a href="admin_items.php">Add Menu Items</a>
    <a href="view_items.php">View Menu Items</a>
    <a href="view_order_items.php">View Orders</a>
</div>

<div class="main">
    <div class="welcome-section">
        <h1>Welcome to Admin Dashboard</h1>
        <p>Hello <?php echo $_SESSION['user_name'] ?? 'Admin'; ?>, here's your restaurant overview.</p>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Customers</h3>
            <div class="stat-number"><?php echo $users_count; ?></div>
        </div>
        
        <div class="stat-card">
            <h3>Menu Items</h3>
            <div class="stat-number"><?php echo $items_count; ?></div>
        </div>
        
        <div class="stat-card">
            <h3>Total Orders</h3>
            <div class="stat-number"><?php echo $orders_count; ?></div>
        </div>
        
        <div class="stat-card">
            <h3>Pending Orders</h3>
            <div class="stat-number"><?php echo $pending_orders; ?></div>
        </div>
    </div>

    <div class="welcome-section">
        <h2>Quick Actions</h2>
        <p>Use the sidebar to manage your restaurant:</p>
        <ul style="margin: 15px 0; padding-left: 20px;">
            <li><strong>Add Menu Items</strong> - Add new dishes to your menu</li>
            <li><strong>View Menu Items</strong> - See all available menu items</li>
            <li><strong>View Orders</strong> - Manage customer orders and update status</li>
        </ul>
    </div>
</div>
    
</body>
</html>