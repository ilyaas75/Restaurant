<?php
include "db.php";

if (isset($_POST["submit"])) {
    // Get form data safely
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $type = "user"; // Default user type
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $checkEmail);

    if (!$result) {
        echo "<h3 style='color:red; text-align:center;'>Database Error: {$conn->error}</h3>";
        exit;
    }

    if (mysqli_num_rows($result) > 0) {
        echo "<h3 style='color:red; text-align:center;'>Email already exists! Please login.</h3>";
    } else {
        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user (added user_type column if available)
        $sql = "INSERT INTO users (name, email, password, address, phone) 
                VALUES ('$name', '$email', '$hashedPassword', '$address', '$phone')";

        if (mysqli_query($conn, $sql)) {
            echo "<h3 style='color:green; text-align:center;'>Registration successful! Redirecting...</h3>";
            // Redirect to login page after 2 seconds
            header("refresh:2;url=login.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Error: {$conn->error}</h3>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Registration</title>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .form {
            max-width: 400px;
            margin: 100px auto;
            background-color: lightblue;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .form label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        .form input,
        .form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: none;
            border-radius: 5px;
            background-color: lightcoral;
            color: white;
        }

        .form input::placeholder,
        .form textarea::placeholder {
            color: #f0f0f0;
        }

        .loginbutton {
            background-color: blue;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
        }

        .loginbutton:hover {
            background-color: darkblue;
        }

        .form p {
            text-align: center;
            color: #333;
        }

        .form a {
            color: blue;
            text-decoration: none;
        }

        .form a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <form class="form" action="register.php" method="post">
        <h2 style="text-align:center;">Register Account</h2>

        <label for="name">Enter Your Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Enter Your Email:</label>
        <input type="email" id="email" name="email"  required>

        <label for="password">Enter Your Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="address">Enter Your Address:</label>
        <textarea class="textarea" id="address" name="address" " required></textarea>

        <label for="phone">Enter Your Phone:</label>
        <input type="text" id="phone" name="phone" required>

        <input class="loginbutton" type="submit" name="submit" value="Sign Up">

        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>

</body>
</html>
