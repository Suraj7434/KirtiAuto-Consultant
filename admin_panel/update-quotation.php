<?php
session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location:login.php");
    exit();
}

include('header.php');
$id = base64_decode($_GET['id']);
 $sql = mysqli_query($conn, "SELECT * From  quotation where quotation_no = '$id'");
  $datavc = $sql->fetch_assoc();
  if($datavc > 0){
    
 $sql = mysqli_query($conn, "SELECT * From  quotation where quotation_no = '$id'");

 while ($datavc = $sql->fetch_assoc()){

$vc  = $datavc['vehicle_no'];
$cid = $datavc['cust_id'];
$pay = $datavc['payment'];
$paystatus = $datavc['payment_status'];

 }
$sql = "SELECT * FROM customer_registration where cust_id = '$cid' AND registrar_id = '$ledid'";
$result = $conn->query($sql);
error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {
    
  $status = $_POST['status'];
  $vc = $_POST['vehicleno'];
  $payment = $_POST['payment'];
  $paymentstatus = $_POST['paymentstatus'];


	// Get all the submitted data from the form
  $sql = "UPDATE `customer_vehicle` SET 
   `status`='Quotation' WHERE vehicle_no = '$vc' AND registrar_id = '$ledid'";
  mysqli_query($conn, $sql);
  // Execute query
  $sql = "UPDATE `quotation` SET 
   `status`='Quotation',
    `payment`='$payment',
    `payment_status`='$paymentstatus' WHERE quotation_no = '$id' AND registrar_id = '$ledid'";

 if (mysqli_query($conn, $sql)) {
   echo '<script>alert("Quotation Created successfully!")</script>';
   
 echo "<script type='text/javascript'> document.location = 'quotation.php'; </script>";
 } else {
   echo '<script>alert("Fail To Upload!")</script>';
 }
}
?>

<?php
include('header.php');
?>
      <!-- Main Content -->
      <div class="main-content">
      <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-6">
                <div class="card">
                  <div class="card-header">
                    <h4>Update Quotation Document</h4>
                  </div>
                  <div class="card-body">
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                      <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 
                              $id1 = $data['ID'];
                            ?>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Quotation No</label>
                      <input type="text" class="form-control" name="quotationno" id="inputAddress" value="<?php echo $id; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Vehicle No</label>
                      <input type="text" class="form-control" name="vehicleno" id="inputAddress" value="<?php echo $vc; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Customer Name</label>
                      <input type="text" class="form-control" name="cname" id="inputAddress" value="<?php echo $data['customer_name']; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Whatsapp No</label>
                      <input type="text" class="form-control" name="whatsapp" id="inputAddress" value="<?php echo $data['whatsapp_no']; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Registrar</label>
                      <input type="text" class="form-control" name="user" id="inputAddress" value="<?php echo $ledname; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">No of Transactions</label>
                      <?php
                          
                            $sql = "SELECT COUNT(*) AS tranm from quotation_transaction where quotation_no = '$id' AND registrar_id = '$ledid' AND transaction_type='transaction'";
                            $resultl = $conn->query($sql);
                            $rowl =  $resultl->fetch_assoc();
                          ?>
                      <input type="text" class="form-control" name="transtotal" id="inputAddress" value="<?php echo $rowl['tranm']; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">No of Documents</label>
                      <?php
                          
                            $sql = "SELECT COUNT(*) AS docm from quotation_documents where quotation_no = '$id' AND registrar_id = '$ledid'";
                            $resultd = $conn->query($sql);
                            $rowd =  $resultd->fetch_assoc();
                          ?>
                      <input type="text" class="form-control" name="doctotal" id="inputAddress" value="<?php echo $rowd['docm']; ?>" required readonly>
                    </div>
                   <div class="form-group col-md-6">
                      <label for="inputAddress">Total Amount</label>
                      <?php
                          
                            $sql = "SELECT SUM(transaction_amount) AS docmt from quotation_transaction where quotation_no = '$id' AND transaction_type ='transaction' AND registrar_id = '$ledid'";
                            $resultt = $conn->query($sql);
                            $rowt =  $resultt->fetch_assoc();
                          ?>
                      <input type="text" class="form-control" name="amounttotal" id="inputAddress" value="<?php echo $rowt['docmt']; ?>" required readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Payment</label>
                      <input type="text" class="form-control" name="payment" id="inputAddress" value="<?php echo $pay; ?>" >
                    </div>
                    <div class="form-group  col-md-6">
                      <label for="inputAddress">Payment Status</label>
                      <select class="form-control" name="paymentstatus" id="inputAddress">
                        <?php
                        if($paystatus == "") { ?>
                          <option value="">Select</option>
                        <?php } else { ?>
                          <option value="<?php echo $rowl['payment_status']; ?>"><?php echo $paystatus; ?></option>
                        <?php } ?>
                        <option value="Paid">Paid</option>
                        <option value="Unpaid">Unpaid</option>
                        <option value="Advance">Advance</option>
                      </select>
                    </div>
                    <button class="btn btn-primary" type="submit" name="upload">Submit</button> 
                    <button class="btn btn-success" type="button" onclick="window.location.href='generate-invoice_no.php?id=<?php echo base64_encode($id); ?>'">Generate Invoice</button>
                    <button class="btn btn-outline-danger" type="button" onclick="window.location.href='quotation.php'">Cancel</button>
                 <?php
                              }} else { ?>
                                <tr>
                                <td colspan="6">No data found</td>
                                </tr>
                            <?php } ?>
                </form>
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


</html>
<?php
 
}
else{
echo "<script type='text/javascript'> document.location = 'quotation.php'; </script>";
}
?>