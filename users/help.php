<body class="splash-index">

<?php 
include("../header.php");
include("../connection.php"); // ✅ DB connection include
?>

<section class="teaser main-teaser bg-top">
  <div class="min-space"></div>
  <div class="min-space"></div>
  <div class="min-space"></div>

<?php 
// ✅ mysqli query
$sql = "SELECT * FROM sv_pages WHERE id=4";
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

<!-- jQuery UI Accordion -->
<link href="http://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
<script src="http://code.jquery.com/jquery-1.10.2.js"></script>
<script src="http://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
<script>
   $(function() {
      $("#accordion-1").accordion();
   });
</script>
<style>
   #accordion-1 { font-size: 14px; }
</style>

<?php echo $content; ?>

<div class="min-space"></div>

<?php include("../footer.php"); ?>

</body>
</html>
