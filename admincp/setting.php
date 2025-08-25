<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php 
include("../connection.php"); // Make sure connection.php uses mysqli_connect()

// Fetch admin settings
$res = mysqli_query($conn, "SELECT * FROM sv_admin_login");
$row = mysqli_num_rows($res);

if($row == 0) {
    $admin_id = "";
    $email_id = "";    
    $admin_name = "";
    $site_name = "";
    $logo = "";
    $favicon = "";
    $site_desc = "";
    $keyword = "";
    $site_url = "";
    $paypal_id = "";
    $cmode = "";
    $smode = "";
} else {            
    $fet = mysqli_fetch_assoc($res);    
    $admin_id = mysqli_real_escape_string($conn, $fet['admin_id']);
    $email_id = mysqli_real_escape_string($conn, $fet['email_id']);
    $admin_name = mysqli_real_escape_string($conn, $fet['user_name']);    
    $site_name = mysqli_real_escape_string($conn, $fet['site_name']);
    $logo = mysqli_real_escape_string($conn, $fet['logo']);        
    $favicon = mysqli_real_escape_string($conn, $fet['favicon']);    
    $site_desc = mysqli_real_escape_string($conn, $fet['site_desc']);    
    $keyword = mysqli_real_escape_string($conn, $fet['keyword']);
    $site_url = mysqli_real_escape_string($conn, $fet['site_url']);
    $paypal_id = mysqli_real_escape_string($conn, $fet['paypal_id']);
    $cmode = mysqli_real_escape_string($conn, $fet['currency_mode']);
    $smode = mysqli_real_escape_string($conn, $fet['paypal_site_mode']);
}

$page = 'setting';
?>

<body>
<div id="wrapper">
    <?php include("top_menu.php") ?>
    <?php include("side_menu.php") ?>
    <div id="page-wrapper">
        <div class="header"> 
            <h1 class="page-header">Setting</h1>
            <ol class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
            </ol>        
        </div>
        <div id="page-inner">
            <div class="panel-body">
                <div class="text-center">
                <?php
                    if(isset($_REQUEST['msg'])) {
                        $msg = $_REQUEST['msg'];
                        if($msg=="Inserted") {
                            echo '<div class="succ-msg">Inserted Successfully</div>';
                        } else if($msg=="Updated") {
                            echo '<div class="succ-msg">Updated Successfully</div>';        
                        }
                    } else {
                        $msg="";
                    }
                ?>                    
                </div>

                <input type="hidden" id="id" name="id" value="<?php echo $admin_id;?>">
                <form name="admin_s" id="admin_s" method="post" enctype="multipart/form-data" action="admin_setting_addcode.php">
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>User Name</label>                
                            <input type="text" id="admin_name" class="form-control" name="admin_name" value="<?php echo $admin_name;?>">
                        </div>
                        <div class="err" id="admin_name_err"></div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Email ID</label>                
                            <input type="text" id="email_id" class="form-control" name="email_id" value="<?php echo $email_id;?>">
                        </div>
                        <div class="err" id="email_err"></div>
                    </div>
                                
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Site Name</label>                
                            <input type="text" id="site_name" class="form-control" name="site_name" value="<?php echo $site_name;?>">
                        </div>
                        <div class="err" id="site_name_err"></div>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Site Logo</label>    
                            <div class="err" style="padding:10px;">[Please select an image 200px / 51px]</div>
                            <input type="file" id="logo" class="form-control" name="logo">
                            <?php if($logo=="") { ?>        
                                <a href="#"><img src="admin-logo/default-logo.png" alt="" style="margin-top:20px;"></a>
                            <?php } else { ?>
                                <a href="admin-logo/<?php echo $logo;?>" target="blank"><img src="admin-logo/<?php echo $logo;?>" alt="" style="margin-top:20px;"></a>
                            <?php } ?>    
                        </div>
                        <div class="err" id="logo_err"></div>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Site  Favicon</label>    
                            <div style="padding:10px;" class="err">[Please select an image 16px / 24px]</div>                            
                            <input type="file" id="favicon" class="form-control" name="favicon">
                            <?php if($favicon!="") { ?>
                                <a href="admin-logo/<?php echo $favicon;?>" target="blank"><img src="admin-logo/<?php echo $favicon;?>" alt="" style="margin-top:20px;"></a>
                            <?php } ?>    
                        </div>
                        <div class="err" id="favicon_err"></div>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Site  Description</label>                
                            <input type="text" id="site_desc" class="form-control" name="site_desc" value="<?php echo $site_desc?>">
                        </div>
                        <div class="err" id="site_desc_err"></div>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Site Keyword</label>                
                            <input type="text" id="keyword" class="form-control" name="keyword" value="<?php echo $keyword;?>">
                        </div>
                        <div class="err" id="site_kwd_err"></div>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="form-group">
                            <label>Site Url</label>                
                            <input type="text" id="site_url" class="form-control" name="site_url" value="<?php echo $site_url;?>">
                        </div>
                        <div class="err" id="site_url_err"></div>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h3 class="text-center">Paypal Setting</h3>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <label>Paypal Id</label>    
                            <input type="text" id="paypal_id" class="form-control" name="paypal_id" value="<?php echo $paypal_id;?>">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <label>Currency Mode</label>    
                            <select id="cmode" name="cmode" class="form-control">
                                <option value="">Select currency</option>
                                <option value="USD" <?php if($cmode=="USD") echo "selected";?>>USD</option>
                                <option value="EUR" <?php if($cmode=="EUR") echo "selected";?>>EUR</option>
                                <option value="INR" <?php if($cmode=="INR") echo "selected";?>>INR</option>
                                <!-- Add other currencies similarly -->
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <label>Paypal site Mode</label>    
                            <select id="smode" name="smode" class="form-control">
                                <option value="">Select</option>
                                <option value="test" <?php if($smode=="test") echo "selected";?>>Test</option>
                                <option value="live" <?php if($smode=="live") echo "selected";?>>Live</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12" style="margin-top:25px;">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>

            </div>
            <?php include("footer.php") ?>
        </div>
    </div>
</body>
</html>
