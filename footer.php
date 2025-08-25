<?php
// Always include connection by absolute path (caller-independent)
require_once __DIR__ . '/connection.php';

// Fallback: agar connection.php me $con tha, to $conn set kar do
if (!isset($conn) && isset($con)) {
    $conn = $con;
}

$resRow = [
    'email_id'   => '',
    'site_name'  => '',
    'logo'       => '',
    'favicon'    => '',
    'site_desc'  => '',
    'keyword'    => '',
    'site_url'   => '',
];

if ($conn) {
    $result = mysqli_query($conn, "SELECT * FROM sv_admin_login LIMIT 1");
    if ($result && mysqli_num_rows($result) > 0) {
        $resRow = mysqli_fetch_assoc($result);
    }
}

$admin_email = $resRow['email_id'];
$site_name   = $resRow['site_name'];
$logo        = $resRow['logo'];
$favicon     = $resRow['favicon'];
$site_desc   = $resRow['site_desc'];
$keyword     = $resRow['keyword'];
$site_url    = $resRow['site_url'];
?>

<footer class="footer">
  <div class="container">

    <div class="footer-content col-lg-3 col-md-3 col-sm-3 col-sm-4 col-lg-4">
      <h5 class="footer-content__title">Quick Links</h5>
      <ul class="footer-content__list">
        <li><a href="<?php echo $site_url; ?>">Home</a></li>
        <li><a href="<?php echo $site_url; ?>/users/howitworks.php">How it Works</a></li>
        <li><a href="<?php echo $site_url; ?>/users/pricing.php">Pricing</a></li>
        <li><a href="<?php echo $site_url; ?>/users/help.php">Help</a></li>
        <li><a href="<?php echo $site_url; ?>/users/order.php">Post your order</a></li>
      </ul>
    </div>

    <div class="footer-content col-lg-3 col-md-3 col-sm-3 col-sm-4 col-lg-4">
      <h5 class="footer-content__title">Services</h5>
      <ul class="footer-content__list">
        <li><a href="#">Laundry</a></li>
        <li><a href="#">Painting</a></li>
        <li><a href="#">Mechanic</a></li>
        <li><a href="#">Wash</a></li>
        <li><a href="#">Electricians</a></li>
      </ul>
    </div>

    <div class="footer-content col-lg-3 col-md-3 col-sm-3">
      <h5 class="footer-content__title">Branches</h5>
      <ul class="footer-content__list">
        <li><a href="#">US</a></li>
        <li><a href="#">Switzerland</a></li>
        <li><a href="#">England</a></li>
        <li><a href="#">Singapore</a></li>
        <li><a href="#">Germany</a></li>
      </ul>
    </div>

    <div class="footer-content col-lg-3 col-md-3 col-sm-3 col-sm-4 col-lg-4">
      <div class="footer-content__social social">
        <h5 class="footer-content__title">Find us online</h5>
        <a class="social__action" href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
        <a class="social__action" href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
        <a class="social__action" href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
      </div>

      <div class="mobile-app">
        <h5 class="footer-content__title">Payment methods:</h5>
        <img src="<?php echo $site_url; ?>/img/visa.png" alt="Visa" />
        <img src="<?php echo $site_url; ?>/img/mastercard.png" alt="Mastercard" />
        <img src="<?php echo $site_url; ?>/img/american_express.png" alt="American express" />
        <img src="<?php echo $site_url; ?>/img/paypal.png" alt="Paypal" />
      </div>
    </div>
  </div>

  <div class="footer__copyright container">
    <p>&copy; <?php echo date("Y"); ?> <?php echo $site_name; ?></p>
  </div>
</footer>
