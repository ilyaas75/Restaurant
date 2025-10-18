<?php
session_start();
include "../db.php";

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "admin") {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT users.id AS user_id, users.name AS user_name, users.email, users.address, users.phone,
               menu_items.id AS item_id, menu_items.image, menu_items.name, menu_items.price, menu_items.category,
               orders.id AS order_id, orders.status 
        FROM orders
        JOIN users ON orders.customer_id = users.id
        JOIN menu_items ON orders.item_id = menu_items.id";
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
    <title>View Orders</title>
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
            overflow-x: auto;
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
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            text-align: center;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="header">
   <a href="../logout.php">Log Out</a>
</div>

<!-- Messages section -->
<?php if(isset($_SESSION['success'])): ?>
    <div class="success-message">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="error-message">
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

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
        <th>Customer ID</th>
        <th>Customer Name</th>
        <th>Customer Email</th>
        <th>Customer Address</th>
        <th>Customer Phone</th>
        <th>Item ID</th>
        <th>Image</th>
        <th>Item Name</th>
        <th>Item Price</th>
        <th>Item Category</th>
        <th>Order ID</th>
        <th>Order Status</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['user_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['item_id']; ?></td>
            <td><img style="width:100px" src="../image/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"></td>
            <td><?php echo $row['name']; ?></td>
            <td>$<?php echo $row['price']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['order_id']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <form action="update_item_status.php" method="post">
                    <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                    <select name="status" style="padding:5px;background-color:blue; color: white;">
                        <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="delivered" <?php echo $row['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                    </select>
                    <input style="color:white; background-color: green; padding: 5px; border: none; cursor: pointer;" 
                           type="submit" name="submit" value="Update">
                </form>
            </td>
        </tr>
        <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>