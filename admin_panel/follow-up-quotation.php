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
$sql = mysqli_query($conn, "SELECT * FROM quotation WHERE quotation_no = '$id'");

while ($datavc = $sql->fetch_assoc()){
    $vc  = $datavc['vehicle_no'];
    $cid = $datavc['cust_id'];
}
$sql = "SELECT * FROM customer_registration WHERE cust_id = '$cid' AND registrar_id = '$ledid'";
$result = $conn->query($sql);

$msg = "";

// If upload button is clicked ...
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quot = $_POST['quotation_no'];
    $vehicle = $_POST['vehicleno'];
    $name =  $_POST['cname'];
    $whats = $_POST['whatsapp'];
    
    if (isset($_POST['transf'])) {
        $status = $_POST['status1'];
        $transf = $_POST['transname'];
        $url = "https://wa.me/$whats?text=Hello, $name your $transf is $status. Contact Us for more information. Your Quotation No is $quot";
    } elseif (isset($_POST['transd'])) {
        $doc = $_POST['doc'];
        $url = "https://wa.me/$whats?text=Hello $name, $doc. Contact Us for more information. Your Quotation No is $quot";
    } elseif (isset($_POST['transp'])) {
        $pay = $_POST['pay'];
        $url = "https://wa.me/$whats?text=Hello $name, $pay. Contact Us for more information. Your Quotation No is $quot";
    }
    echo "<script type='text/javascript'>window.onload = function() {window.open('$url', '_blank');}</script>";
}
?>

<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-12">
          <div class="card">
            <div class="card-header">
              <h4>Follow Up</h4>
            </div>
            <div class="card-body">
              <form method="POST" action="">
                <div class="form-row">
                  <?php
                    if (mysqli_num_rows($result) > 0) {
                      while($data = mysqli_fetch_assoc($result)) { 
                  ?>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Invoice No</label>
                    <input type="text" class="form-control" name="quotation_no" id="inputAddress" value="<?php echo $id; ?>" readonly>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Customer Name</label>
                    <input type="text" class="form-control" name="cname" id="inputAddress" value="<?php echo $data['customer_name']; ?>" readonly>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Whatsapp No</label>
                    <input type="text" class="form-control" name="whatsapp" id="inputAddress" value="<?php echo $data['whatsapp_no']; ?>"readonly>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Registrar</label>
                    <input type="text" class="form-control" name="user" id="inputAddress" value="<?php echo $ledname; ?>" readonly>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="inputAddress">Transactions</label>
                    <select id="inputState" class="form-control" name="transname">
                      <option>Select</option>
                      <?php
                      $sql = mysqli_query($conn, "SELECT * FROM quotation_transaction WHERE quotation_no = '$id' AND transaction_type='transaction'");
                      while ($datatra = $sql->fetch_assoc()){
                      ?>
                      <option><?php echo $datatra['transaction_name']; ?></option>
                      <?php 
                      }
                      ?>
                      <option>All Transactions</option>
                    </select>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="inputState">Status</label>
                    <input type="text" class="form-control" name="status1" id="inputAddress" >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Document Status</label>
                    <input type="text" class="form-control" name="doc" id="inputAddress" >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Payment Status</label>
                    <input type="text" class="form-control" name="pay" id="inputAddress" >
                  </div>
                </div>
                <button class="btn btn-info" type="submit" name="transf">Send Transaction Follow UP</button> 
                <button class="btn btn-primary" type="submit" name="transd">Send Documents Report</button> 
                <button class="btn btn-warning" type="submit" name="transp">Send Payment Status</button> 
                <a href="quotation.php" class="btn btn-outline-danger">Cancel</a>
                <?php
                    }
                  } else { 
                ?>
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
<!-- General JS Scripts -->
<script src="assets/js/app.min.js"></script>
<!-- JS Libraries -->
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