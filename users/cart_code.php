<?php
include("../connection.php");	
session_start();

if (isset($_SESSION['phone_no'])) {
    $user = $_SESSION['phone_no'];
} else {
    if (!isset($_COOKIE['phone_no'])) {
        $rand = strtotime(date("Y-m-d H:i:s"));
        setcookie('phone_no', $rand, time() + (86400 * 30), '/'); // cookie valid for 30 days
        $user = $rand; // assign the generated value
    } else {
        $user = $_COOKIE['phone_no'];
    }
}

// ✅ Check if action is passed
if (isset($_REQUEST['action'])) {
    $type = $_REQUEST['action'];

    if ($type == 'add') {
        $str            = intval($_REQUEST['id']); // safer
        $qty            = intval($_REQUEST['qty']);
        $packages_price = floatval($_REQUEST['pack']);

        // get sub-service details
        $sel = mysqli_query($conn, "SELECT * FROM sv_services_sub WHERE sid='$str'");
        $row = mysqli_fetch_array($sel);
        $price = $row['price'];

        // check if already in cart
        $result = mysqli_query($conn, "SELECT * FROM sv_cart 
                                       WHERE sub_services_id='$str' 
                                       AND phone_no='$user' 
                                       AND status='pending'");
        $numrow = mysqli_num_rows($result);

        if ($numrow == 0) {
            mysqli_query($conn, "INSERT INTO sv_cart(sub_services_id, qty, amount, packages_price, phone_no, status)
                                 VALUES('$str','$qty','$price','$packages_price','$user','pending')");
            echo "Inserted";
        } else {
            mysqli_query($conn, "UPDATE sv_cart 
                                 SET qty='$qty', amount='$price', packages_price='$packages_price', status='pending' 
                                 WHERE phone_no='$user' AND sub_services_id='$str'");
            echo "Updated";
        }
    } elseif ($type == 'delete') {
        if (isset($_REQUEST['hid'])) {
            $hid = intval($_REQUEST['hid']);
            if (mysqli_query($conn, "DELETE FROM sv_cart WHERE id='$hid'")) {
                echo "Deleted";
            }
        }
    }
} else {
    echo "No action specified";
}
?>
