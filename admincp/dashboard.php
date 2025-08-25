<!DOCTYPE html>
<?php 
include("../connection.php");
@session_start();

if(!isset($_SESSION['user_nam'])) {
    header("Location:index.php");
    exit();
} else {
    // Session se username lo
    $user_name = mysqli_real_escape_string($conn, $_SESSION['user_nam']);

    // DB se user ka record nikaalo
    $res = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM sv_admin_login WHERE user_name='$user_name'"));

    // Yaha DB se aaya hua username escape karo
    $uname = mysqli_real_escape_string($conn, $res['user_name']);
}

$page = 'dashboard';
$curr_date = date("Y-m-d"); // current date set kiya
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<body>
    <div id="wrapper">
        <?php include("top_menu.php") ?>
        <?php include("side_menu.php") ?>
	   
        <div id="page-wrapper">
            <div class="header"> 
                <h1 class="page-header">
                    Dashboard <small>Summary of your App</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Dashboard</a></li>
                </ol> 
            </div>

            <div id="page-inner">

                <?php 
                // Total admins
                $query = mysqli_query($conn, "SELECT * FROM sv_admin_login");
                $num = mysqli_num_rows($query);

                // Today Orders
                $query1 = mysqli_query($conn, "SELECT * FROM sv_user_order WHERE date='$curr_date'");
                $num1 = mysqli_num_rows($query1);

                // Total Users
                $query2 = mysqli_query($conn, "SELECT * FROM sv_user_profile");
                $num2 = mysqli_num_rows($query2);

                // Total Orders
                $query3 = mysqli_query($conn, "SELECT * FROM sv_user_order");
                $num3 = mysqli_num_rows($query3);
                ?>
                
                <div class="row">
                    <div class="col-md-3 col-sm-12 col-xs-12">
                        <div class="panel panel-primary text-center no-boder blue">
                            <div class="panel-left pull-left blue">
                                <i class="fa fa-user fa-5x" aria-hidden="true"></i>
                            </div>
                            <div class="panel-right">
                                <h3><?php echo $num; ?></h3>
                                <strong> Today Users &nbsp;</strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-12 col-xs-12">
                        <div class="panel panel-primary text-center no-boder blue">
                            <div class="panel-left pull-left blue">
                                <i class="fa fa-sort fa-5x"></i>
                            </div>
                            <div class="panel-right">
                                <h3><?php echo $num1; ?></h3>
                                <strong> Today Orders</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12 col-xs-12">
                        <div class="panel panel-primary text-center no-boder blue">
                            <div class="panel-left pull-left blue">
                                <i class="fa fa-users fa-5x"></i>
                            </div>
                            <div class="panel-right">
                                <h3><?php echo $num2; ?></h3>
                                <strong> Total no of Users</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12 col-xs-12">
                        <div class="panel panel-primary text-center no-boder blue">
                            <div class="panel-left pull-left blue">
                                <i class="fa fa-shopping-cart fa-5x"></i>
                            </div>
                            <div class="panel-right">
                                <h3><?php echo $num3; ?></h3>
                                <strong> Total No of Orders</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // Last 7 days report
                $last_date1 = date('Y-m-d', strtotime("-1 days"));
                $last_date2 = date('Y-m-d', strtotime("-2 days"));
                $last_date3 = date("Y-m-d", strtotime("-3 days"));
                $last_date4 = date("Y-m-d", strtotime("-4 days"));
                $last_date5 = date("Y-m-d", strtotime("-5 days"));
                $last_date6 = date("Y-m-d", strtotime("-6 days"));

                function getOrderCount($conn, $date) {
                    $res = mysqli_query($conn, "SELECT * FROM sv_user_order WHERE date='$date'");
                    return mysqli_num_rows($res);
                }

                $date1 = getOrderCount($conn, $curr_date);
                $date2 = getOrderCount($conn, $last_date1);
                $date3 = getOrderCount($conn, $last_date2);
                $date4 = getOrderCount($conn, $last_date3);
                $date5 = getOrderCount($conn, $last_date4);
                $date6 = getOrderCount($conn, $last_date5);
                $date7 = getOrderCount($conn, $last_date6);

                $javas  = "{ label: '$last_date6', y: $date7 },";
                $javas .= "{ label: '$last_date5', y: $date6 },";
                $javas .= "{ label: '$last_date4', y: $date5 },";
                $javas .= "{ label: '$last_date3', y: $date4 },";
                $javas .= "{ label: '$last_date2', y: $date3 },";
                $javas .= "{ label: '$last_date1', y: $date2 },";
                $javas .= "{ label: '$curr_date', y: $date1 },";
                ?>
                
                <h3 class="chart-title">Last 7 Days Order Report</h3>
                <head>  
                    <script type="text/javascript">
                    window.onload = function () {
                        var dps = [<?php echo $javas; ?>];
                        var chart = new CanvasJS.Chart("chartContainer", {
                            animationEnabled: true,
                            axisX:{ gridColor: "Silver", tickColor: "silver" },                        
                            toolTip:{ shared:true },
                            theme: "theme2",
                            axisY: { gridColor: "Silver", tickColor: "silver" },
                            legend:{ verticalAlign: "center", horizontalAlign: "right" },
                            data: [
                                {        
                                    type: "line",
                                    showInLegend: true,
                                    lineThickness: 2,
                                    name: "Orders",
                                    markerType: "square",
                                    color: "#F08080",
                                    dataPoints: dps
                                }			
                            ],
                            axisX: { title: "Last 7 days" },
                            axisY: { title: "No of Orders" },
                            legend:{
                                cursor:"pointer",
                                itemclick:function(e){
                                    if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                                        e.dataSeries.visible = false;
                                    } else {
                                        e.dataSeries.visible = true;
                                    }
                                    chart.render();
                                }
                            }
                        });
                        chart.render();
                    }
                    </script>
                    <script type="text/javascript" src="js/canvasjs.min.js"></script>
                </head>
                <body>
                    <div id="chartContainer" style="height: 300px; width: 100%;"></div>
                </body>

                <div class="col-lg-12" style="margin-top:50px;">		
                    <?php include("footer.php") ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
