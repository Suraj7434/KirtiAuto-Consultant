<?php

session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location:login.php");
    exit();
}
include('header.php');

$sql = mysqli_query($conn, "SELECT * FROM quotation WHERE status = 'Pending' AND registrar_id = '$ledid'");

$sids = array(); // Store multiple values of $sid in an array

while ($datatra = $sql->fetch_assoc()){
    $sids[] = $datatra['cust_id']; // Add $sid value to the array
    $qids[] = $datatra['quotation_no'];
}
error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['trremove'])) {


  $trid = $_POST['trid'];
  
	// Get all the submitted data from the form
	$sql = "DELETE FROM `quotation_transaction` WHERE quotation_no = '$trid'";
	mysqli_query($conn, $sql);
	$sql = "DELETE FROM `quotation_documents` WHERE quotation_no = '$trid'";
	mysqli_query($conn, $sql);
	 $sql = "DELETE FROM `quotation` WHERE quotation_no = '$trid'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Removed successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'manage-quotation.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
    
	}
}
?> 
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Customer Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th>
                              #
                            </th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Vehicle No</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          for ($i = 0; $i < count($sids); $i++) {
                            $sid = $sids[$i];
                            $qid = $qids[$i];
                        
                            $query = "SELECT * FROM customer_registration WHERE registrar_id = '$ledid' AND cust_id = '$sid'";
                            $result = mysqli_query($conn, $query);
                        
                            // Fetching and displaying all values from customer_registration table
                            while ($data = $result->fetch_assoc()) {
                         ?>
                          <tr>
                              <form method="POST" action="" enctype="multipart/form-data">
                            <td>
                            <?php echo $qid; ?>
                              <input type="hidden" name="trid" class="text-center" value="<?php echo $qid; ?>" readonly style="border:none;width: 100px;">
                            </td>
                            <td><?php echo $data['customer_name']; ?></td>
                            <td><?php echo $data['email_id']; ?></td>
                            <td><?php echo $data['mobile']; ?></td>
                            <?php 
                            $sql = mysqli_query($conn, "SELECT * FROM quotation WHERE quotation_no = '$qid'");
                            while ($datav = $sql->fetch_assoc()){
                            ?>
                            <td><?php echo $datav['vehicle_no']; ?></td>
                            
                            <td><?php echo $datav['status']; ?></td>
                            <?php
                            }
                            ?>
                            <td>
                                
                      <a href="update-transaction-quotation.php?id=<?php echo base64_encode($qid); ?>" class="btn btn-primary"><i class="fa fa-eye"></i></a>
                      <button class="btn btn-danger " type="submit" name="trremove"><i class="fa fa-trash"></i></button>
                       </td>
                       </form>
                          </tr>
                          <?php
                              }}?>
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
  <script src="assets/bundles/datatables/datatables.min.js"></script>
  <script src="assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
  <script src="assets/bundles/jquery-ui/jquery-ui.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/datatables.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- datatables.html  21 Nov 2019 03:55:25 GMT -->
</html>