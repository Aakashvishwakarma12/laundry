<?php
include('../connection.php');
$type=$_REQUEST['typ'];
if($type=='add')
{
	$packages_name=mysql_real_escape_string($_POST['pname']);
	$price=mysql_real_escape_string($_POST['price']);
	$desc=mysql_real_escape_string($_POST['desc']);			
	mysql_query("insert into sv_packages(packages_name,price,description)values('$packages_name','$price','$desc')");	
		$msg="Inserted";				
	header("Location:packages.php?msg=".$msg);
}
else if($type=='update')
{
	
	$packages_name=mysql_real_escape_string($_POST['pname']);
	$price=mysql_real_escape_string($_POST['price']);
	$desc=mysql_real_escape_string($_POST['desc']);	
	$id=$_POST['hid'];
		mysql_query("update sv_packages set packages_name='$packages_name', price='$price',description='$desc' where id='$id'");
			$msg="Updated";		
		header("Location:packages.php?msg=".$msg);		
}
else if($type=='delete')
{
	$hid=mysql_real_escape_string($_REQUEST["hid"]);		
	if(mysql_query("delete from sv_packages where id='$hid'")) 
		echo "Deleted";
	else 
		echo "Error";
}  
?>
