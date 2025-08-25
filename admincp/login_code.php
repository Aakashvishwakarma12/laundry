<?php
include("../connection.php");
session_start();

// connection check
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_nam = mysqli_real_escape_string($con, $_POST['uname']);  
    $pwd = mysqli_real_escape_string($con, $_POST['pwd']);

    // Password ko md5 se hash karo
    $new_pwd = md5($pwd);

    // Query run karo
    $sql = "SELECT * FROM sv_admin_login WHERE user_name='$user_nam' AND password='$new_pwd'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 0) {
        // Invalid login
        header("Location: login.php?msg=Invalid username or password");
        exit();
    } else {
        // Valid login
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin'] = $row['user_name']; // session set
        header("Location: dashboard.php"); // redirect to dashboard
        exit();
    }
}
?>
