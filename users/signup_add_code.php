<?php
include('../connection.php'); // define $conn = mysqli_connect(...);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $email_id  = mysqli_real_escape_string($conn, $_POST['email_id']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);
    $pwd       = mysqli_real_escape_string($conn, md5($password));
    $phone_no  = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $city      = mysqli_real_escape_string($conn, $_POST['city']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    $pin_code  = mysqli_real_escape_string($conn, $_POST['pin_code']);
    $gender    = mysqli_real_escape_string($conn, $_POST['gender']);
    $cur_date  = date("Y-m-d"); 

    // Check if phone already exists
    $res = mysqli_query($conn, "SELECT * FROM sv_user_profile WHERE phone_no='$phone_no'");
    if (mysqli_num_rows($res) == 0) {
        mysqli_query($conn, "INSERT INTO sv_user_profile
            (name,email_id,password,phone_no,city,address,pin_code,gender,date)
            VALUES('$name','$email_id','$pwd','$phone_no','$city','$address','$pin_code','$gender','$cur_date')");

        // Get admin info
        $query1 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM sv_admin_login LIMIT 1"));
        $site_name = $query1['site_name'];
        $from      = $query1['email_id'];
        $logo      = $query1['logo'];
        $imgSrc    = $query1['site_url']."/admincp/admin-logo/$logo";

        $subject = 'Your Account created Successfully'; 
        $message = "<html><body>
        <div style='padding:10px;background:#E0E0E0;text-align:center;'>
            <img height='50' src='$imgSrc' alt='$site_name'>
        </div>
        <p>$site_name - $subject</p>
        <p>User Name - $phone_no</p>
        <p>Password - $password</p>
        <p>All rights reserved @ $site_name</p>
        </body></html>";

        $headers  = "From: $from\r\n";
        $headers .= "MIME-Version: 1.0\r\n"; 
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n"; 

        mail($email_id, "Account Details - $site_name", $message, $headers);

        header("Location: sign_in.php?msg=success");
        exit;
    } else {
        header("Location: sign_in.php?msg=Exist");
        exit;
    }
}
?>
