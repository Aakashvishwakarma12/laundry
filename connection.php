<?php
date_default_timezone_set('Asia/Kolkata');

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'loundry'; // ← yahi aapka actual DB name ho (agar 'laundary' hai to isko 'laundary' kar do)

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Backward compatibility (agar kahin $con use ho raha ho):
$con = $conn;
