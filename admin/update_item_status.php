<?php
session_start();
include "../db.php";

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "admin") {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST["submit"])) {
    // Validate and sanitize inputs
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST["status"]);
    
    // Validate status value
    $allowed_statuses = ['pending', 'delivered'];
    if (!in_array($status, $allowed_statuses)) {
        $_SESSION['error'] = "Invalid status value";
        header("Location: view_order_items.php");
        exit();
    }
    
    // Update query with correct variable
    $sql = "UPDATE orders SET status = '$status' WHERE id = '$order_id'";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        $_SESSION['error'] = "Error updating order: " . mysqli_error($conn);
        header("Location: view_order_items.php");
        exit();
    } else {
        $_SESSION['success'] = "Order status updated successfully";
        header("Location: view_order_items.php");
        exit();
    }
} else {
    // If form wasn't submitted properly
    header("Location: view_order_items.php");
    exit();
}
?>