<?php

session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location:login.php");
    exit();
}
include('config.php');

$lead = $_SESSION['register_id'];
$sql = mysqli_query($conn, "SELECT * From  users where register_id = '$lead'");

 while ($dataled = $sql->fetch_assoc()){

  $ledid  = $dataled['register_id'];
  $ledname  = $dataled['name'];
  $ledmobile  = $dataled['mobile'];
  $ledadd = $dataled['address'];

 }
?> 
<!DOCTYPE html>
<html lang="en">


<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <link rel="icon" href="rto.png" type="image/x-icon"/>
  <title>Manish Motors</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <link rel="stylesheet" href="assets/bundles/datatables/datatables.min.css">
  <link rel="stylesheet" href="assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/bundles/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="assets/bundles/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">
  <link rel="stylesheet" href="assets/bundles/select2/dist/css/select2.min.css">
  <link rel="stylesheet" href="assets/bundles/jquery-selectric/selectric.css">
  <link rel="stylesheet" href="assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
  <link rel="stylesheet" href="assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/bundles/datatables/datatables.min.css">
  <link rel="stylesheet" href="assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="assets/css/custom.css">
  
  <style>
        /* CSS style for displaying text in red color */
        .expired {
            color: red;
        }
    </style>
</head>

<body background="388076.jpg">
        <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
          <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar sticky">
            <div class="form-inline mr-auto">
              <ul class="navbar-nav mr-3">
                <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
                      collapse-btn"> <i data-feather="align-justify"></i></a></li>
                <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                    <i data-feather="maximize"></i>
                  </a></li>
                <li>
                <h3>Welcome Admin!</h3>
                </li>
              </ul>
            </div>
            <ul class="navbar-nav navbar-right">
              
              <li class="dropdown"><a href="#" data-toggle="dropdown"
                  class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="assets/img/user.png"
                    class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
                <div class="dropdown-menu dropdown-menu-right pullDown">
                  <div class="dropdown-title">Hello <?php echo $ledname;?></div>
                  <a href="profile.php" class="dropdown-item has-icon"> <i class="far
                        fa-user"></i> Profile
                  </a> <a href="setting.php" class="dropdown-item has-icon"> <i class="fas fa-cog"></i>
                    Settings
                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="logout.php" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                    Logout
                  </a>
                </div>
              </li>
            </ul>
          </nav>
          <div class="main-sidebar sidebar-style-2">
            <aside id="sidebar-wrapper">
              <div class="sidebar-brand">
                <a href="dashboard.php"><img alt="image" src="rto.png" class="header-logo" /> <span
                    class="logo-name">RTO</span>
                </a>
              </div>
              <ul class="sidebar-menu">
                <li class="menu-header">Main</li>
                <li class="dropdown">
                  <a href="dashboard.php" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
                </li>
                <li class="dropdown">
                  <a href="customer-details.php" class=" nav-link"><i data-feather="users"></i><span>Customer</span></a>
                </li>
                <li class="dropdown">
                  <a href="tarns&doc.php" class="nav-link"><i data-feather="command"></i><span>Trans & Doc</span></a>
                </li>
                <li class="dropdown">
                  <a href="quotation.php" class="nav-link"><i data-feather="edit"></i><span>Quotation</span></a>
                </li>
                <li class="dropdown">
                  <a href="invoice.php" class="nav-link"><i data-feather="book"></i><span>Invoice</span></a>
                </li>
                <li class="dropdown">
                  <a href="reports.php" class="nav-link"><i data-feather="file-text"></i><span>Reports</span></a>
                </li>
                <li class="dropdown">
                  <a href="profile.php" class="nav-link"><i data-feather="user"></i><span>Profile</span></a>
                </li>
                <li class="dropdown">
                  <a href="setting.php" class="nav-link"><i data-feather="settings"></i><span>Settings</span></a>
                </li>
                <li class="dropdown">
                  <a href="logout.php" class="nav-link"><i data-feather="log-out"></i><span>Logout</span></a>
                </li>

              </ul>
            </aside>
          </div>