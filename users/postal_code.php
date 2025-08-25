<?php
include('../connection.php');
@session_start();
$phone_no=mysql_real_escape_string($_SESSION['phone_no']);
$postal_code=mysql_real_escape_string($_POST['postal_code']);
		header("Location:order.php?city_name=".$postal_code);	
?>
