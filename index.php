<?php 
include "db.php";
session_start();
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
    <title>Restaurant</title>
    <style type="text/css">
        *{
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .navbar{
            display: flex;
            padding: 10px;
            background-color: gray;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a{
            text-decoration: none;
            padding: 10px;
            color: white;
        }
        .navbar a:hover{
            color: gold;
        }
        .navbar ul li{
             list-style: none;
             display: inline-block;
        }
        .navbar ul li a{
            text-decoration: none;
            color: white;
        }
        .header{
            background-color: lightcoral;
            padding: 40px;
            text-align: center;
        }
        .header h1{
            margin-bottom: 10px;
        }
        .product_card{
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }
        .card img{
            width:300px;
            border-radius: 5px;
        }
        .card{
            background-color:white;
            margin: 5px;
            text-align: center;
            padding: 20px;
        }
        .card:hover{
            transform: translateY(-5px);
        }
        .card a{
            text-decoration: none;
            background-color: green;
            display: inline-block;
            padding: 20px;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">Home</a>
        <ul>
            <?php if(!isset($_SESSION['user_id'])){ ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Registration</a></li>
            <?php } ?>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <li><a href="user_dashboard.php">Dashboard</a></li>
            <?php } ?>
        </ul>  
    </nav>
    <header class="header">
        <h1>Order Your Favorite Item</h1>
        <hr>
        <?php if(isset($_GET['added_message'])){
            $message = $_GET['added_message'];
        ?>
            <h2 style="color:green;"><?php echo $message; ?></h2>
        <?php } ?>
    </header>
    <section class="product_card">
        <?php while($row = mysqli_fetch_array($result)) { ?>
            <div class="card">
                <img src="image/<?php echo $row['image']; ?>" alt="Menu Item">
                <h3><?php echo $row['name']; ?></h3>
                <p>$<?php echo $row['price']; ?></p>
                <?php if(isset($_SESSION['user_id'])){ ?>
                    <a href="order_now.php?user_id=<?php echo $_SESSION['user_id']; ?>&menu_id=<?php echo $row['id']; ?>">Order Now</a>
                <?php } ?>
                <?php if(!isset($_SESSION['user_id'])){ ?>
                    <a href="login.php">Order Now</a>
                <?php } ?>
            </div>
        <?php } ?>
    </section>
</body>
</html>