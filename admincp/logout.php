<?php
session_start();
$_SESSION = array(); // sab session variables clear karne ke liye
session_destroy();   // session destroy

header("Location: index.php?msg=Logged out successfully");
exit();
?>
