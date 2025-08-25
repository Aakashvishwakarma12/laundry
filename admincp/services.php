<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include("../connection.php"); ?>
<?php 
$services_id = $services_name = "";

if(isset($_REQUEST['services_id'])) {		
    $services_id = mysqli_real_escape_string($conn, $_REQUEST['services_id']);
    $res = mysqli_query($conn, "SELECT * FROM sv_services WHERE services_id='$services_id'");
    $row = mysqli_num_rows($res);

    if($row == 0) {
        $services_id = "";
        $services_name = "";
    } else {			
        $fet = mysqli_fetch_assoc($res);	
        $services_name = mysqli_real_escape_string($conn, $fet['services_name']);	
    }		
}

$page = 'services';
?>

<body>
    <div id="wrapper">
        <?php include("top_menu.php") ?>
        <?php include("side_menu.php") ?>
        <div id="page-wrapper">
            <div class="header"> 
                <h1 class="page-header">Services</h1>
                <ol class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                </ol>		
            </div>
            <input type="hidden" id="hid" name="hid" value="<?php echo $services_id;?>">
            <div id="page-inner">
                <div class="panel-body">
                    <div class="text-center">
                        <?php
                        if(isset($_REQUEST['msg'])) {
                            $msg = $_REQUEST['msg'];
                            if($msg=="Inserted") {
                                echo '<div class="succ-msg">Inserted Successfully.</div>';
                            } else if($msg=="Updated") {
                                echo '<div class="succ-msg">Updated Successfully</div>';		
                            } else if($msg=="Deleted") {
                                echo '<div class="succ-msg">Deleted Successfully</div>';		
                            }
                        }
                        ?>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-3"></div>
                    <div class="col-lg-6 col-md-6 col-sm-6 table-bg">
                        <div class="form-group">
                            <label>Services Name</label>				
                            <input type="text" id="sname" class="form-control" name="sname" value="<?php echo $services_name;?>">
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <?php if($services_id) { ?>
                                <button type="button" class="btn btn-primary" onclick="services_funct('update')">Update</button>
                            <?php } else { ?>
                                <button type="button" class="btn btn-primary" onclick="services_funct('add')">Add</button>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3"></div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">Services</div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>SNo</th>
                                                <th>Services Name</th>
                                                <th>Update</th>
                                                <th>Delete</th>	
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $sno=0;
                                        $res = mysqli_query($conn, "SELECT * FROM sv_services ORDER BY services_id DESC");
                                        while($row = mysqli_fetch_assoc($res)) {
                                            $sno++;
                                            $services_id = mysqli_real_escape_string($conn, $row['services_id']);				
                                            $services_name = mysqli_real_escape_string($conn, $row['services_name']);				
                                        ?> 
                                            <tr>
                                                <td><?php echo $sno; ?></td>
                                                <td><?php echo $services_name; ?></td>
                                                <td><a href="services.php?services_id=<?php echo $services_id;?>"><img src="images/file_edit.png"  alt="update" title="update" ></a></td>
                                                <td><a href="javascript:services_del('<?php echo $services_id;?>');"><img src="images/delete.png" alt="" title="delete"></a></td>
                                            </tr>
                                        <?php } ?>		
                                        </tbody>															
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include("footer.php") ?>
            </div>
        </div>
    </div>
</body>
</html>
