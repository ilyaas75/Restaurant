<?php
session_start();
include "db.php";

if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "user"){
        if(isset($_GET["user_id"]) && isset($_GET["menu_id"])){
            $user_id = mysqli_real_escape_string($conn, $_GET["user_id"]);
            $item_id = mysqli_real_escape_string($conn, $_GET["menu_id"]);
            $status = "pending";
            
            $sql = "INSERT INTO orders (customer_id, item_id, status) VALUES ('$user_id', '$item_id', '$status')";
            $result = mysqli_query($conn, $sql);
            
            if(!$result){
                echo "Error: " . mysqli_error($conn);
            } else {
                $message = "Order added successfully";
                header("Location: index.php?added_message=" . urlencode($message));
                exit();
            }
        }
    } else if($_SESSION['user_type'] == "admin"){
        header("Location: admin/admin_dashboard.php");
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}
?>