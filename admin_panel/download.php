

<?php

include('config.php');

$id = base64_decode($_GET['id']);

$sql = mysqli_query($conn,"SELECT * FROM customer_registration where vehicle_no ='$id'");
while ($datacust = $sql->fetch_assoc()){

    $custname  = $datacust['client_name'];
    $custmobile  = $datacust['mobile_no'];
    $custemail  = $datacust['email_id'];
    $custstatus = $datacust['status'];
    $ledname = $datacust['registrar'];
     }
$sql = mysqli_query($conn, "SELECT * From  users where name = '$ledname'");

 while ($dataled = $sql->fetch_assoc()){

$ledname  = $dataled['name'];
$ledmobile  = $dataled['mobile'];
$ledaddress  = $dataled['address'];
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
<ul class="list-unstyled text-left">
<li><strong>Invoiced To</strong></li>
<li><?php echo $custname;?></li>
<li><?php echo $custmobile;?></li>
<li><?php echo $custemail;?></li>
</ul>
</div>
<div class="invoice-items">
<div class="table-responsive" style="overflow: hidden; outline: none;" tabindex="0">
    <style type="text/css">
		body
		{
		    counter-reset: Serial;          
		}

		table
		{
		    border-collapse: separate;
		}

		tr td:first-child:before
		{
		  counter-increment: Serial;      
		  content: counter(Serial); 
		}
	</style>
<table class="table table-bordered" border="1" cellpadding="10">
<thead>
<tr>
<th class="per25 text-center">#</th>
<th class="per70 text-center">Description</th>
<th class="per25 text-center">Total</th>
</tr>
</thead>

<tbody>

   <?php 
   $sql = mysqli_query($conn,"SELECT * FROM quotation_transaction where vehicle_no ='$id' AND transaction_type ='transaction' AND user ='$ledname'");
while ($dataquo = $sql->fetch_assoc()){
     ?>
        <tr> 
         
     <td></td>
<td><?php echo $dataquo['transaction_name']; ?></td>
 <td class="text-center">₹ <?php echo $dataquo['transaction_amount']; ?></td>
 </tr>
 <?php
    }
    ?>

<?php 
   $sql = mysqli_query($conn,"SELECT * FROM quotation_transaction where vehicle_no ='$id' AND transaction_type ='expenses' AND user ='$ledname'");
while ($dataquoe = $sql->fetch_assoc()){
     ?>
        <tr> 
         
     <td></td>
<td><?php echo $dataquoe['transaction_name']; ?></td>
 <td class="text-center"> ₹<?php echo $dataquoe['transaction_amount']; ?></td>
 </tr>
 <?php
    }
    ?>
</tbody>
<tfoot>
<tr>
<th colspan="2" class="text-right">Transaction Total:</th>
<?php
                             $sql = "SELECT SUM(transaction_amount) AS vehicle from quotation_transaction WHERE vehicle_no ='$id' AND transaction_type ='transaction' AND user ='$ledname'";
                             $resultv = $conn->query($sql);
                               $rowv =  $resultv->fetch_assoc();
                             ?>
<th class="text-center">₹ <?php echo $rowv['vehicle']; ?></th>
</tr>
<tr>
<th colspan="2" class="text-right">Expense Total:</th>
<?php
                             $sql = "SELECT SUM(transaction_amount) AS total from quotation_transaction WHERE vehicle_no ='$id' AND transaction_type ='expenses' AND user ='$ledname'";
                             $resultll = $conn->query($sql);
                               $rowll =  $resultll->fetch_assoc();
                             ?>
<th class="text-center ">₹ <?php echo $rowll['total']; ?></th>
</tr>
<tr>
<th colspan="2" class="text-right">Total:</th>
<?php
                             $sql = "SELECT SUM(transaction_amount) AS total from quotation_transaction WHERE vehicle_no ='$id' AND user ='$ledname'";
                             $resultll = $conn->query($sql);
                               $rowll =  $resultll->fetch_assoc();
                             ?>
<th class="text-center">₹ <?php echo $rowll['total']; ?></th>
</tr>
</tfoot>
</table>
</div>
</div>
<div class="invoice-footer mt25">
<button class="btn btn-danger" id="download_button">Download</button>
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