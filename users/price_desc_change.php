<?php
	include("../connection.php");
	@session_start();
	
	$str=$_REQUEST['id'];
	$price="";
	$sel=mysql_query("select * from sv_packages where id='$str'");
	$row=mysql_fetch_array($sel);
	$price.=$row['price'];
	$price.="&&";
	$price.=$row['description'];
   echo $price;
	
?>