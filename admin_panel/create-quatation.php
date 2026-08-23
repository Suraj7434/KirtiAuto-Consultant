<?php
include('header.php');
$id = base64_decode($_GET['id']);
 $sql = mysqli_query($conn, "SELECT * From  quotation where quotation_no = '$id'");
  $datavc = $sql->fetch_assoc();
  if($datavc > 0){
$qssid = $id;
 $sql = mysqli_query($conn, "SELECT * From  quotation where quotation_no = '$id'");

 while ($datavc = $sql->fetch_assoc()){

$vc  = $datavc['vehicle_no'];
$cid = $datavc['cust_id'];

 }
$sql = "SELECT * FROM customer_registration where cust_id = '$cid' AND registrar_id = '$ledid'";
$result = $conn->query($sql);


error_reporting(0);

$msg = "";

// If transaction button is clicked ...
if (isset($_POST['transaction'])) {
  
  $transname = $_POST['transname'];
  
  
 
  $transamount  = $_POST['transamount'];
  $vehicle_no = $_POST['vehicle_no'];
  $name =  $_POST['clientname'];
  $status = 'Pending';
  $quotation_no = $_POST['quotation_no'];
  
    $sql = "UPDATE `customer_registration` SET `status`='$status' WHERE cust_id = '$cid'";
    mysqli_query($conn, $sql);
     

	// Get all the submitted data from the form

  $sql = "INSERT INTO `quotation_transaction`(`quotation_no`, `cust_id`, `registrar_id`, `vehicle_no`, `transaction_name`, `transaction_amount`, `transaction_type`, `status`)
  VALUES ('$quotation_no','$cid','$ledid','$vehicle_no','$transname','$transamount','transaction','$status')";


	// Execute query
            mysqli_query($conn, $sql);
	// Now let's move the uploaded image into the folder: image
	
}

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['expenses'])) {

  $expenname = $_POST['expname'];
  $expenamount  = $_POST['expamount'];
  $vehicle_no = $_POST['vehicle_no'];
  $status = 'Pending';
  $quotation_no = $_POST['quotation_no'];
  
  $sql = "UPDATE `customer_registration` SET `status`='$status' WHERE cust_id = '$cid'";
    mysqli_query($conn, $sql);


	// Get all the submitted data from the form
	$sql = "INSERT INTO `quotation_transaction`(`quotation_no`, `cust_id`, `registrar_id`, `vehicle_no`, `transaction_name`, `transaction_amount`, `transaction_type`, `status`)
  VALUES ('$quotation_no','$cid','$ledid','$vehicle_no','$expenname','$expenamount','expenses','$status')";
   
	// Execute query
        mysqli_query($conn, $sql);
}


error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['documents'])) {
  
  $vehicle_no = $_POST['vehicle_no'];
  $quotation_no = $_POST['quotation_no'];
    $checkbox_values = $_POST['checkbox'];


// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO `quotation_documents`(`quotation_no`, `cust_id`, `registrar_id`, `vehicle_no`, `D_id`, `status`)
VALUES ('$quotation_no','$cid','$ledid','$vehicle_no',?, 'Pending')");

// Bind values and execute statement for each checkbox value
foreach ($checkbox_values as $value) {
    $stmt->bind_param("s", $value);
    $stmt->execute();
}

// Close statement and connection
$stmt->close();
}


error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['trremove'])) {


  $trid = $_POST['trid'];
  
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `quotation_transaction` WHERE ID = '$trid'";

	// Execute query
        mysqli_query($conn, $sql);
	
}

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['docremove'])) {


  $vehicle_no = $_GET['id'];
  $dcname = $_POST['dcnam'];
  
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `quotation_documents` WHERE D_id = '$dcname'";

	// Execute query
        mysqli_query($conn, $sql);
	
}

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['allremove'])) {


  $quotation_no = $_POST['allid'];
  
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `quotation_documents` WHERE quotation_no = '$quotation_no'";
    $sql1 = "DELETE FROM `quotation_transaction` WHERE quotation_no = '$quotation_no'";
    $sql2 = "DELETE FROM `quotation` WHERE quotation_no = '$quotation_no'";

                // Execute query
        mysqli_query($conn, $sql);
        mysqli_query($conn, $sql1);
        if(mysqli_query($conn, $sql2)){
          echo "<script type='text/javascript'> document.location = 'customer-quotation.php'; </script>";
        }       

	
}
?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h4>Create Quatation</h4>
                    <form method="POST" action="" enctype="multipart/form-data">
                      <input type="hidden" name="allid" value="<?php echo $id; ?>">
                      <button class="btn btn-danger " type="submit" name="allremove">Cancel</button>
                    </form>
                  </div>
                  <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 

                            ?>
                  <div class="card-body">
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                      <div class="form-group col-md-6">
                      <label for="inputAddress">Quotation No</label>
                      <input type="text" class="form-control" name="quotation_no" id="inputAddress" value="<?php echo $id; ?>" readonly>
                    </div>
                  <div class="form-group col-md-6">
                      <label for="inputAddress">Vehicle No</label>
                      <input type="text" class="form-control" name="vehicle_no" id="inputAddress" value="<?php echo $vc; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Client Name</label>
                      <input type="text" class="form-control" name="clientname" id="inputAddress" value="<?php echo $data['customer_name']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Whatsapp No</label>
                      <input type="text" class="form-control" name="whatsapp" id="inputAddress" value="<?php echo $data['whatsapp_no']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Mobile No</label>
                      <input type="text" class="form-control" name="mobile" id="inputAddress" value="<?php echo $data['mobile']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Email ID</label>
                      <input type="text" class="form-control" name="email" id="inputAddress" value="<?php echo $data['email_id']; ?>" readonly>
                    </div>
                      <div class="form-group col-md-6">
                      <label for="inputAddress">Registrar</label>
                      <input type="text" class="form-control" value="<?php echo $ledname; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Registrar Mobile</label>
                      <input type="text" class="form-control" value="<?php echo $ledmobile; ?>" readonly>
                    </div>
                    </div>
                  </div>
                  <?php
                              }} else { ?>
                                <tr>
                                <td colspan="8">No data found</td>
                                </tr>
                            <?php } ?>
                 
                </div>
              </div>
              <div class="col-md-6 ">
                <div class="card">
                  <div class="card-header">
                    <h4>Add transaction</h4>
                  </div>
                  <div class="card-body">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                    <label for="inputAddress">Transaction</label>
                        <select id="inputState" class="form-control" name="transname" required>
                        <option>Select</option>
                        <?php
                        $sql = mysqli_query($conn, "SELECT * From  transaction_details where registrar_id = '$ledid'");

                            while ($datatra = $sql->fetch_assoc()){
                          
                            ?>
                          <option><?php echo $datatra['transaction_name']; ?></option>
                        
                      <?php 
                       }
                       ?></select>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Amount</label>
                      <input type="text" name="transamount" class="form-control" >
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Expenses</label>
                      <input type="text" name="expname" class="form-control" >
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Amount</label>
                      <input type="text" name="expamount" class="form-control">
                    </div>
                    </div>
                         <label class="d-block" >Select Documents Required</label> 
                      
    <?php
    $sql = mysqli_query($conn, "SELECT * FROM transaction_documents WHERE registrar_id = '$ledid'");

    while ($datatra = $sql->fetch_assoc()) {
        $data1 = $datatra['transaction_documents'];
        $data2 = $datatra['T_id'];

        // Use a single checkbox to select both values
        ?>
        <div class="form-check form-check-inline">
            <label for="checkbox_<?php echo $data2; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $data1; ?></label>
            <input type="checkbox" class="form-check-input" name="checkbox[]" value="<?php echo $data2; ?>" id="checkbox_<?php echo $data2; ?>">
        </div>
        <?php
    }
    ?>

                    <div class="text-center " style="padding-top: 10px;">
                      <button class="btn btn-primary " type="submit" name="transaction">Add Transaction</button> 
                      <button class="btn btn-warning " type="submit" name="expenses">Add Expenses</button> 
                      <button class="btn btn-info " type="submit" name="documents">Add Documents</button>
                       <a href="add-quotation.php?id=<?php echo base64_encode($qssid); ?>" class="btn btn-success">Next</a>
                    </div>
                    </div>
                </form>
                  </div>
                 
                </div>
              </div>
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Transaction Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th>
                              #
                            </th>
                            <th>Vehicle No</th>
                            <th>Expenses Name</th>
                            <th>Expenses Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sql = mysqli_query($conn, "SELECT * From  quotation_transaction where  quotation_no ='$id' AND registrar_id = '$ledid'");


                            while ($dataled = $sql->fetch_assoc()){
                          
                            ?>
                          <tr>
                          <form method="POST" action="" enctype="multipart/form-data">
                              <td><?php echo $id; ?></td>
                              <td><?php echo $vc; ?></td>
                            <input type="hidden" name="trid" class="text-center" value="<?php echo $dataled['ID']; ?>" readonly style="border:none;width: 100px;">
                            
                            <td><?php echo $dataled['transaction_name']; ?></td>
                            <td><?php echo $dataled['transaction_amount']; ?></td>
                            <td>
                              <div><?php echo $dataled['status']; ?></div>
                            </td>
                            <td><button class="btn btn-danger " type="submit" name="trremove">Remove</button> </td>
                            </form>
                          </tr>
                            <?php } ?>
                            
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Transaction Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th>
                              #
                            </th>
                            <th>Vehicle No</th>
                            <th>Document Name</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sql = mysqli_query($conn, "SELECT * from quotation_documents WHERE quotation_no='$id'");

                            while ($dataled = $sql->fetch_assoc()){
                          
                            ?>
                          <tr>
                          <form method="POST" action="" enctype="multipart/form-data">
                              <td><?php echo $id; ?></td>
                              <td><?php echo $vc; ?></td>
                              <?php
                              $sql1 = mysqli_query($conn, "SELECT * from transaction_documents WHERE T_id='$dataled[D_id]'");
                              while ($dataled1 = $sql1->fetch_assoc()){
                              ?>
                            <td><?php echo $dataled1['transaction_documents']; ?></td>
                            <?php } ?>
                            <input type="hidden" value="<?php echo $dataled['D_id']; ?>" name="dcnam">
                            <td><button class="btn btn-danger " type="submit" name="docremove">Remove</button> </td>
                            </form>
                          </tr>
                            <?php } ?>
                            
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
      <?php
      include('footer.php');
      ?>
    </div>
  </div>
  <!-- General JS Scripts -->
  <script src="assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <script src="assets/bundles/cleave-js/dist/cleave.min.js"></script>
  <script src="assets/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
  <script src="assets/bundles/jquery-pwstrength/jquery.pwstrength.min.js"></script>
  <script src="assets/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script src="assets/bundles/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
  <script src="assets/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
  <script src="assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
  <script src="assets/bundles/select2/dist/js/select2.full.min.js"></script>
  <script src="assets/bundles/jquery-selectric/jquery.selectric.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/forms-advanced-forms.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- forms-advanced-form.html  21 Nov 2019 03:55:08 GMT -->
</html>
<?php
 
}
else{
echo "<script type='text/javascript'> document.location = 'quotation.php'; </script>";
}
?>