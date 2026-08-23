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
  

 }
$id = $_GET['id'];
$query = "SELECT * FROM customer_registration where registrar = '$ledname' AND ID = '$id' OR vehicle_no='$id'";
$result = mysqli_query($conn, $query);


error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['update'])) {

  $id = $_GET['id'];
  $vehicle_no = $_POST['vehicle_no'];
  $dl_no = $_POST['dl_no'];
  $name =  $_POST['clientname'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $whatsapp = $_POST['whatsapp'];
  $status = $_POST['status'];
  $date1 = $_POST['date1'];
  $date2 = $_POST['date2'];
  $date3 = $_POST['date3'];
  $date4 = $_POST['date4'];
  $date5 = $_POST['date5'];
  $date6 = $_POST['date6'];
  $date7 = $_POST['date7'];
  $date8 = $_POST['date8'];
  $prof = $_POST['prof'];


	// Get all the submitted data from the form
	 $sql = "UPDATE `customer_registration` SET 
	 `vehicle_no`='$vehicle_no',
	 `driving_license_no`='$dl_no',
	 `client_name`='$name',
	 `whatsapp_no`='$whatsapp',
	 `mobile_no`='$mobile',
	 `email_id`='$email',
	 `DL_expiry_date`='$date1',
	 `vehicle_fitness_expiry_date`='$date2',
	 `insurance_expiry_date`='$date3',
	 `permit_expiry_date`='$date4',
	 `authorization_expiry_date`='$date5',
	 `professional_tax`='$prof',
	 `road_tax_expiry_date`='$date6',
	 `environment_tax_expiry_date`='$date7',
	 `puc_expiry_date`='$date8',
	 `status`='$status' WHERE `vehicle_no`='$vehicle_no'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Customer Updated successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'customer-details.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
    
	}
}
error_reporting(0);

$msg = "";

if (isset($_POST['remove'])) {
     $vehicle_no = $_POST['vehicle_no'];
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `customer_registration` WHERE vehicle_no = '$vehicle_no'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Transaction removed successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'customer-details.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
	}
}
?>
<?php
include('header.php');
?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Customer Registration</h4>
                  </div>
                  <div class="card-body">
                     <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 

                            ?>
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                  <div class="form-group col-md-6">
                      <label for="inputAddress">Vehicle No</label>
                      <input type="text" class="form-control" name="vehicle_no" id="inputAddress"  value="<?php echo $data['vehicle_no']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Driving License No</label>
                      <input type="text" class="form-control" name="dl_no" id="inputAddress"  value="<?php echo $data['driving_license_no']; ?>">
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Client Name</label>
                      <input type="text" class="form-control" name="clientname" id="inputAddress" value="<?php echo $data['client_name']; ?>" >
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Whatsapp No</label>
                      <input type="text" class="form-control" name="whatsapp" id="inputAddress"  value="<?php echo $data['whatsapp_no']; ?>">
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Mobile</label>
                      <input type="text" class="form-control" name="mobile" id="inputAddress"  value="<?php echo $data['mobile_no']; ?>" >
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Email</label>
                      <input type="email" class="form-control" name="email" id="inputAddress"  value="<?php echo $data['email_id']; ?>">
                    </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                    $expiryDate = $data['DL_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                    ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">DL Expiry Date</label>
                      <input type="date" class="form-control" name="date1" id="inputAddress" value="<?php echo $data['DL_expiry_date']; ?>">
                    <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>
                    </div>
                <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['vehicle_fitness_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Vehicle Fitness Expiry Date</label>
                      <input type="date" class="form-control" name="date2" id="inputAddress" value="<?php echo $data['vehicle_fitness_expiry_date']; ?>">
                        <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>
                    </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['insurance_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Insurance Expiry Date</label>
                      <input type="date" class="form-control" name="date3" id="inputAddress" value="<?php echo $data['insurance_expiry_date']; ?>">
                      <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>
                        </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['permit_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Permit Expiry Date</label>
                      <input type="date" class="form-control" name="date4" id="inputAddress" value="<?php echo $data['permit_expiry_date']; ?>">
                    <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>
                    </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['authorization_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Authorization Expiry Date</label>
                      <input type="date" class="form-control" name="date5" id="inputAddress" value="<?php echo $data['authorization_expiry_date']; ?>">
                    <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>  
                    </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['road_tax_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Road Tax Expiry Date</label>
                      <input type="date" class="form-control" name="date6" id="inputAddress" value="<?php echo $data['road_tax_expiry_date']; ?>">
                    <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?> 
                    </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['environment_tax_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Environment Tax Expiry Date</label>
                      <input type="date" class="form-control" name="date7" id="inputAddress" value="<?php echo $data['environment_tax_expiry_date']; ?>">
                    <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>
                    </div>
                    <?php 
                   $currentDate = date('Y-m-d');
                   $expiryDate = $data['puc_expiry_date'];

                    // Calculate the difference between the two dates
                    $datetime1 = new DateTime($currentDate);
                    $datetime2 = new DateTime($expiryDate);
                    $interval = $datetime1->diff($datetime2);

                    // Format the difference as years, months, and days
                    $dateDiff = $interval->format('%R%y years %m months %d days');
                ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">PUC Expiry Date</label>
                      <input type="date" class="form-control" name="date8" id="inputAddress" value="<?php echo $data['puc_expiry_date']; ?>">
                    <?php 
                         // Check if the document has expired
                         if ($datetime2 < $datetime1) {
                        echo "The document has expired {$dateDiff} ago.";
                    } else {
                        echo "The document will expire in {$dateDiff}.";
                    }
                        ?>  
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Professional Tax</label>
                      <input type="text" class="form-control" name="prof" id="inputAddress" value="<?php echo $data['professional_tax']; ?>">
                    </div>
                      <div class="form-group col-md-6">
                        <label for="inputState">State</label>
                        <select id="inputState" class="form-control" name="status" >
                          <option>Active</option>
                          <option>Deactive</option>
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                      <label for="inputAddress">Registrar</label>
                      <input type="text" class="form-control" value="<?php echo $ledname; ?>" readonly>
                    </div>
                    </div>
                    <button class="btn btn-primary " type="submit" name="update">Update</button> 
                    <button class="btn btn-danger " type="submit" name="remove">Remove</button> 
                    <a href="customer-details.php " class="btn btn-outline-danger">Cancel</a>
                 
                </form>
                <?php
                              }} else { ?>
                                <tr>
                                <td colspan="8">No data found</td>
                                </tr>
                            <?php } ?>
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


</html>