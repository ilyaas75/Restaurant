<?php
include "db.php";
session_start();

if (isset($_POST["submit"])) {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    // Check if user exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<h3 style='color:red; text-align:center;'>Database Error: " . mysqli_error($conn) . "</h3>";
        exit;
    }

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_type'] = $row['type'];
            
           // In the login success section, replace with:
        if($_SESSION['user_type'] == "admin"){
        header("Location: admin/admin_dashboard.php");
        exit();
     } else {
        header("Location: user_dashboard.php");
        exit();
    }
        } else {
            echo "<h3 style='color:red; text-align:center;'>Incorrect password!</h3>";
        }
    } else {
        echo "<h3 style='color:red; text-align:center;'>No account found with this email!</h3>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style type="text/css">
        .form input {
            display: block;
            padding: 10px;
            margin-bottom: 10px;
            background-color: lightcoral;
            color: white;
            width: 100%;
            box-sizing: border-box;
        }
        .form {
            position: fixed;
            top: 35%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 30px;
            background-color: lightblue;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 300px;
        }
        .loginbutton {
            background-color: blue !important;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            width: 100%;
        }
        .loginbutton:hover {
            background-color: darkblue;
        }
        .form label {
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <form class="form" action="login.php" method="post">
        <label>Enter Your Email:</label>
        <input type="email" name="email" required>

        <label>Enter Your Password:</label>
        <input type="password" name="password" required>

        <input class="loginbutton" type="submit" name="submit" value="Login">

        <p>Go for Registration: <a href="register.php">Register</a></p>
    </form>
</body>
</html>