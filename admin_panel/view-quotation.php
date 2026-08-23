<?php

session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location:login.php");
    exit();
}
include('config.php');
$lead = $_SESSION['loggeduser'];
$sql = mysqli_query($conn, "SELECT * From  users where id = '$lead'");

 while ($dataled = $sql->fetch_assoc()){

$ledname  = $dataled['name'];
$ledmobile  = $dataled['mobile'];
$ledaddress  = $dataled['address'];
 }
$id = $_GET['id'];

$sql = mysqli_query($conn,"SELECT * FROM customer_registration where vehicle_no ='$id' AND registrar = '$ledname'");
while ($datacust = $sql->fetch_assoc()){

    $custname  = $datacust['client_name'];
    $custmobile  = $datacust['mobile_no'];
    $custemail  = $datacust['email_id'];
    $custstatus = $datacust['status'];
     }

$sql = mysqli_query($conn,"SELECT * FROM quotation_transaction where vehicle_no ='$id' AND user = '$ledname'");
while ($dataquo = $sql->fetch_assoc()){
     
         $custname  = $datacust['client_name'];
         $custmobile  = $datacust['mobile_no'];
         $custemail  = $datacust['email_id'];
         $custstatus = $datacust['status'];
     }

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['transaction'])) {

    $transname = $_POST['transname'];
    
  $transamount  = $_POST['transamount'];
  $vehicle_no = $_POST['vehicle_no'];
  $name =  $_POST['clientname'];
  $status = $_POST['status'];
  
    $sql = "UPDATE `customer_registration` SET `status`='$status' WHERE vehicle_no = '$id'";
    mysqli_query($conn, $sql);


	// Get all the submitted data from the form
	 $sql = "INSERT INTO `quotation_transaction`(`vehicle_no`, `client_name`, `user`, `transaction_name`, `transaction_amount`, `status`) 
     VALUES ('$vehicle_no','$name','$ledname','$transname','$transamount','$status')";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Transaction Added successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'create-quatation.php?id=$id'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
    
	}
}

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['expenses'])) {

  $expenname = $_POST['expname'];
  $expenamount  = $_POST['expamount'];
  $vehicle_no = $_POST['vehicle_no'];
  $name =  $_POST['clientname'];
  $status = $_POST['status'];
  
  $sql = "UPDATE `customer_registration` SET `status`='$status' WHERE vehicle_no = '$id'";
    mysqli_query($conn, $sql);


	// Get all the submitted data from the form
	 $sql = "INSERT INTO `quotation_transaction`(`vehicle_no`, `client_name`, `user`, `transaction_name`, `transaction_amount`, `status`) 
     VALUES ('$vehicle_no','$name','$ledname','$expenname','$expenamount','$status')";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Expenses Added successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'create-quatation.php?id=$id'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
    
	}
}

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['trremove'])) {


  $trid = $_POST['trid'];
  
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `quotation_transaction` WHERE ID = '$trid'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Removed successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'create-quatation.php?id=$id'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
    
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">


<title>Receipt</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
<style type="text/css">
    	body{
    margin-top:10px;
    background:#eee;    
}
    </style>
</head>
<body>
<div class="container bootdey">
<div class="row invoice row-printable">
<div class="col-md-10">

<div class="panel panel-default plain" id="dash_0">

<div class="panel-body p30">
<div class="row">

<div class="col-lg-6">

<div class="invoice-logo"><img width="100" src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Invoice logo"></div>
</div>

<div class="col-lg-6">

<div class="invoice-from">
<ul class="list-unstyled text-right"><br>
<li><?php echo $ledname;?></li>
<li><?php echo $ledmobile;?></li>
<li><?php echo $ledaddress;?></li>
</ul>
</div>
</div>

<div class="col-lg-12">

<div class="invoice-details mt25">
<div class="well">
<ul class="list-unstyled mb0">
<li><strong>Invoice</strong> #936988</li>
<li><strong>Invoice Date:</strong> </li>
<li><strong>Vehicle No:</strong> <?php echo $id;?></li>
<li><strong>Status:</strong> <span class="label label-primary"><?php echo $custstatus;?></span></li>
</ul>
</div>
</div>
<div class="invoice-to mt25">
<ul class="list-unstyled">
<li><strong>Invoiced To</strong></li>
<li><?php echo $custname;?></li>
<li><?php echo $custmobile;?></li>
<li><?php echo $custemail;?></li>
</ul>
</div>
<div class="invoice-items">
<div class="table-responsive" style="overflow: hidden; outline: none;" tabindex="0">
<table class="table table-bordered">
<thead>
<tr>
<th class="per70 text-center">Description</th>
<th class="per5 text-center">Qty</th>
<th class="per25 text-center">Total</th>
</tr>
</thead>
<tbody>
<tr>
<td>1024MB Cloud 2.0 Server - elisium.dynamic.com (12/04/2014 - 01/03/2015)</td>
<td class="text-center">1x</td>
 <td class="text-center">$25.00 USD</td>
</tr>
<tr>
<td>Logo design</td>
<td class="text-center">1</td>
<td class="text-center">$200.00 USD</td>
</tr>
<tr>
<td>Backup - 1024MB Cloud 2.0 Server - elisium.dynamic.com</td>
<td class="text-center">12</td>
<td class="text-center">$12.00 USD</td>
</tr>
</tbody>
<tfoot>
<tr>
<th colspan="2" class="text-right">Sub Total:</th>
<th class="text-center">$237.00 USD</th>
</tr>
<tr>
<th colspan="2" class="text-right">20% VAT:</th>
<th class="text-center">$47.40 USD</th>
</tr>
<tr>
<th colspan="2" class="text-right">Credit:</th>
<th class="text-center">$00.00 USD</th>
</tr>
<tr>
<th colspan="2" class="text-right">Total:</th>
<th class="text-center">$284.4.40 USD</th>
</tr>
</tfoot>
</table>
</div>
</div>
<div class="invoice-footer mt25">
<p class="text-center">Generated on Monday, October 08th, 2015 <a href="#" class="btn btn-default ml15"><i class="fa fa-print mr5"></i> Print</a></p>
</div>
</div>

</div>

</div>
</div>

</div>

</div>
</div>
<script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
<script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script type="text/javascript">
	
</script>
</body>
</html>