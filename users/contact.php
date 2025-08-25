<?php
include('../connection.php');
?>

<body class="splash-index">

<?php 
include("../header.php");
include("validation.php");
?>

<section class="teaser bg-top">
  <div class="min-space"></div>
  <div class="min-space"></div>
  <div class="min-space"></div>

<?php 
// ✅ mysqli query
$sql = "SELECT * FROM sv_pages WHERE id=5";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $query = mysqli_fetch_assoc($result);
    $content = $query['page_content'];
    $page_name = $query['page_name'];
} else {
    $content = "No content found!";
    $page_name = "Page Not Found";
}
?>

<h1 class="sub-title"><?php echo $page_name; ?></h1>
<div class="min-space"></div>
<div class="min-space"></div>
</section>

<div class="container">
<?php
if(isset($_REQUEST['msg']))
{
	$msg=$_REQUEST['msg'];
	if($msg=="Inserted")
	{
		echo '<div class="succ-msg">Your Enquiry sent successfully. We will get back to you soon..</div>';
	}
	else if($msg=="Error")
	{
		echo '<div class="err-msg">Server Error</div>';		
	}
}
else
{
	$msg="";
}
?>
</div>

<section class="teaser">
<form class="form-large" action="javascript:contact('add')" accept-charset="UTF-8" method="post" id="f1">

<div class="container apply_form">
<div class="min-space"></div>

<div class="col-lg-6 col-md-6 col-sm-6">
  <div class="col-lg-12 col-md-12 col-sm-12">
    <span class="title">Name</span>
    <input type="text" value="" class="user-login__input user-login__input validate[required]" id="name">
    <span id="name_error"></span>
  </div>
  <div class="col-lg-12 col-md-12 col-sm-12">
    <span class="title">Email</span>
    <input type="text" value="" class="user-login__input user-login__input validate[required,custom[email]] text-input" id="email">
    <span id="email_error"></span>
  </div>
  <div class="col-lg-12 col-md-12 col-sm-12">
    <span class="title">Phone No</span>
    <input type="text" value="" class="user-login__input user-login__input validate[required,custom[number]] text-input" id="pho_no">
  </div>
  <div class="col-lg-12 col-md-12 col-sm-12">
    <span class="title">Message</span>
    <input type="text" value="" class="user-login__input user-login__input validate[required]" id="msg">
  </div>
  <div class="col-lg-12 col-md-12 col-sm-12">
    <input type="submit" class="user-login__action" value="Send">
  </div>
</div>

<div class="col-lg-6 col-md-6 col-sm-6">
  <?php echo $content; ?>
</div>

</div>
</form>
		
<div class="min-space"></div>
</section>

<?php include("../footer.php"); ?>

</body>
</html>
