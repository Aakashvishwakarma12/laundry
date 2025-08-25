<body class="splash-index">
    
<?php 
include("../header.php");
include("validation.php");
?>

<section class="teaser main-teaser bg-top">
  <div class="min-space"></div>
  <div class="min-space"></div>
  <div class="min-space"></div>
  <h1 class="sub-title">Sign In / Register</h1>
  <div class="min-space"></div>
  <div class="min-space"></div>
</section>

<div class="user-login-container">
  <div class="user-login-errors"></div>
  
  <div class="container">
    <?php
    if(isset($_REQUEST['msg'])) {
      $msg=$_REQUEST['msg'];
      if($msg=="success") {
        echo '<div class="succ-msg">Account created successfully. Please login to your account.</div>';
      } elseif($msg=="Exist") {
        echo '<div class="err-msg">Phone No already exists.</div>';		
      } elseif($msg=="Invalid") {
        echo '<div class="err-msg">Invalid username or password.</div>';		
      }
    }
    ?>
  </div>

  <div class="container">
    <div class="min-space"></div>
    
    <!-- SIGN IN -->
    <div class="col-lg-6 col-md-6 col-sm-6">
      <div class="user-login">
        <h1 class="user-login__heading">Sign in to your account</h1>
        <form class="form-large" action="javascript:login();" method="post" id="login_form">
          <input placeholder="Phone No" type="tel"  
                 class="user-login__input validate[required,custom[number]]" 
                 name="login_phone_no" id="login_phone_no" />
          
          <input placeholder="Password"  
                 class="user-login__input user-login__input--password validate[required]" 
                 type="password" name="login_password" id="login_password" />
          
          <input type="submit" value="Sign In" class="user-login__action" />
          
          <a class="user-login__forgot-password" href="forgot.php">Forgot your password?</a>
          <input value="true" type="hidden" name="user[remember_me]" id="user_remember_me" />
        </form>
      </div>
    </div>
    
    <!-- SIGN UP -->
    <div class="col-lg-6 col-md-6 col-sm-6">
      <div class="user-login">
        <h1 class="user-login__heading">Create an account</h1>
        <form class="form-large" action="signup_add_code.php" method="post" id="register_form">
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="text" placeholder="Name" 
                   class="user-login__input validate[required]" 
                   name="name" id="reg_name">
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="text" placeholder="Email Id"  
                   class="user-login__input user-login__input--email validate[required,custom[email]]" 
                   name="email_id" id="reg_email">
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="tel" placeholder="Phone No"   
                   class="user-login__input user-login__input--tel validate[required,custom[number]]" 
                   name="phone_no" id="reg_phone_no">
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="password" placeholder="Password"  
                   class="user-login__input validate[required]" 
                   name="password" id="reg_password">
          </div>	
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="text" placeholder="City"  
                   class="user-login__input validate[required]" 
                   name="city" id="reg_city">
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="text" placeholder="Address"  
                   class="user-login__input validate[required]" 
                   name="address" id="reg_address">
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <input type="text" placeholder="Pin Code"  
                   class="user-login__input validate[required,custom[number]]" 
                   name="pin_code" id="reg_pincode">
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-6">
            <select id="reg_gender" name="gender" class="user-login__input validate[required]">
              <option value="">Gender</option>
              <option value="1">Male</option>
              <option value="2">Female</option>
            </select>
          </div>
          
          <input type="submit" value="Sign Up" class="user-login__action" />
        </form>
      </div>
    </div>
    
  </div>
</div>

<?php include("../footer.php") ?>
</body>
</html>
