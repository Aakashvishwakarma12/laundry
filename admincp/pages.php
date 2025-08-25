<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php 
include("../connection.php"); 
header('Content-Type: text/html; charset=utf-8');

if(isset($_REQUEST['id'])) {        
    $id = mysqli_real_escape_string($conn, $_REQUEST['id']);
    $res = mysqli_query($conn, "SELECT * FROM sv_pages WHERE id='$id'");
    $row = mysqli_num_rows($res);
            
    if($row > 0) {
        $fet = mysqli_fetch_assoc($res);    
        $id = $fet['id'];
        $page_name = $fet['page_name'];    
        $page_content = $fet['page_content'];                    
        $typ = "update";        
    }
} else {
    $typ = "insert"; // agar naya page add karna ho
}

$page = 'pages';
?>

<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
<script src="js/tinymce/tinymce.min.js"></script> 
<style>
.space_btn { margin: 30px 0; }
</style>
</head>
<body>
<div id="wrapper">
    <?php include("top_menu.php") ?>
    <?php include("side_menu.php") ?>
    <div id="page-wrapper" >
        <div class="header"> 
            <h1 class="page-header">Pages</h1>
            <ol class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Pages</a></li>
            </ol>        
        </div>

        <input type="hidden" id="hid" name="hid" value="<?php echo $postal_id;?>">

        <div id="page-inner">
            <div class="panel-body">
                <div class="text-center">
                <?php
                if(isset($_REQUEST['msg'])) {
                    $msg = $_REQUEST['msg'];
                    if($msg=="Updated") {
                        echo '<div class="succ-msg">Updated Successfully.</div>';
                    }
                } else {
                    $msg="";
                }
                ?>
                </div>

<form name="admin_s" id="admin_s" method="post" enctype="multipart/form-data" action="pages_addcode.php" accept-charset="utf-8">
    <input type="hidden" id="typ" name="typ" value="<?php echo $typ;?>">
    <input type="hidden" id="id" name="id" value="<?php echo $id;?>">
    
    <?php if(isset($_REQUEST['id'])) { ?>
        <input type="text" class="form-control" required="required" id="pname" name="pname" value="<?php echo $page_name;?>">
        <br>
        <textarea id="page_content" rows="20" style="width:100%" name="page_content"><?php echo $page_content;?></textarea>
        <button type="submit" class="btn btn-primary space_btn">Update</button>
    <?php } ?>
</form>

            </div>
        
            <div id="page-inner"> 
                <div class="row">
                    <div class="col-md-12">
                        <!-- Advanced Tables -->
                        <div class="panel panel-default">
                            <div class="panel-heading">Pages</div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>SNo</th>
                                                <th>Page Name</th>
                                                <th>Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $sno = 0;
                                        $res = mysqli_query($conn, "SELECT * FROM sv_pages");
                                        while($row = mysqli_fetch_assoc($res)) {
                                            $sno++;
                                            $id = $row['id'];                
                                            $page_name = $row['page_name'];                
                                        ?>                                        
                                            <tr>
                                                <td><?php echo $sno; ?></td>
                                                <td><?php echo $page_name; ?></td>
                                                <td><a href="pages.php?id=<?php echo $id;?>"><img src="images/file_edit.png"  alt="update" title="update" ></a></td>
                                            </tr>
                                        <?php } ?>        
                                        </tbody>                                    
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!--End Advanced Tables -->
                    </div>
                </div>
            </div>

            <?php include("footer.php") ?>
        </div>
    </div>
</body>
</html>
