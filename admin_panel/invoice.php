<?php
include('header.php');

$query = "SELECT * FROM invoice WHERE registrar_id = '$ledid'";
$result = mysqli_query($conn, $query);

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['trremove'])) {


  $trid = $_POST['trid'];

  // Get all the submitted data from the form
  $sql = "DELETE FROM `invoice_transaction` WHERE invoice_no = '$trid'";
  $sql1 = "DELETE FROM `invoice_document` WHERE invoice_no = '$trid'";
  $sql2 = "DELETE FROM `invoice` WHERE invoice_no = '$trid'";

  // Execute query

  if (mysqli_query($conn, $sql)) {
    if (mysqli_query($conn, $sql1)) {
      if (mysqli_query($conn, $sql2)) {
        echo '<script>alert("Removed successfully!")</script>';
        echo "<script type='text/javascript'> document.location = 'invoice.php'; </script>";
      } else {
        echo '<script>alert("Fail To Upload!")</script>';
      }
    } else {
      echo '<script>alert("Fail To Upload!")</script>';
    }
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
          <div class="card" style="background-color: transparent;">
            <div class="card-header">
              <h4>Invoice Details</h4>
            </div>
            <div class="card-body">
              <div class="row ">
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <div class="card">
                    <div class="card-statistic-4">
                      <div class="align-items-center justify-content-between">
                        <div class="row ">
                          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                              <h5 class="font-15">Total Transaction: </h5>
                              <?php
                              $sql = "SELECT SUM(transaction_amount) AS vehicle from invoice_transaction WHERE transaction_type = 'transaction' AND registrar_id = '$ledid'";
                              $resultv = $conn->query($sql);
                              $rowv = $resultv->fetch_assoc();
                              $transt = $rowv['vehicle'];
                              ?>
                              <h2 class="text-center">
                                <?php echo $rowv['vehicle']; ?>
                              </h2>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <div class="card">
                    <div class="card-statistic-4">
                      <div class="align-items-center justify-content-between">
                        <div class="row ">
                          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                              <h5 class="font-15">Total Expenses: </h5>
                              <?php
                              $sql = "SELECT SUM(transaction_amount) AS total from invoice_transaction WHERE transaction_type = 'expenses' AND registrar_id = '$ledid'";
                              $resultll = $conn->query($sql);
                              $rowll = $resultll->fetch_assoc();
                              $expt = $rowll['total'];
                              ?>
                              <h2 class="text-center">
                                <?php echo $rowll['total']; ?>
                              </h2>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <div class="card">
                    <div class="card-statistic-4">
                      <div class="align-items-center justify-content-between">
                        <div class="row ">
                          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                            <div class="card-content">
                              <h5 class="font-15">Total Profit: </h5>
                              <?php
                              $sql = "SELECT SUM('$transt'-'$expt') AS total";
                              $resultll = $conn->query($sql);
                              $rowll = $resultll->fetch_assoc();
                              ?>
                              <h2 class="text-center">
                                <?php echo $rowll['total']; ?>
                              </h2>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th>
                        Invoice No
                      </th>
                      <th>Name</th>
                      <th>Whatsapp No</th>
                      <th>Vehicle No</th>
                      <th>Total Amount</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody style="background-color: white;">
                    <?php
                    if (mysqli_num_rows($result) > 0) {

                      while ($data = mysqli_fetch_assoc($result)) {
                        $cid = $data['cust_id'];
                        $id = $data['invoice_no'];
                        $sql = "SELECT * FROM `customer_registration` WHERE cust_id = '$cid'";
                        $result1 = mysqli_query($conn, $sql);
                        $data1 = mysqli_fetch_assoc($result1);

                        ?>
                        <tr>
                          <form method="POST" action="" enctype="multipart/form-data">
                            <td>
                              <?php echo $data['invoice_no']; ?>
                              <input type="hidden" name="trid" class="text-center"
                                value="<?php echo $data['invoice_no']; ?>" readonly style="border:none;width: 100px;">
                            </td>
                            <td>
                              <?php echo $data1['customer_name']; ?>
                            </td>
                            <td>
                              <?php echo $data1['whatsapp_no']; ?>
                            </td>
                            <td>
                              <?php echo $data['vehicle_no']; ?>
                            </td>
                            <td>
                              <?php

                              $sql = "SELECT SUM(transaction_amount) AS docmt from invoice_transaction where invoice_no = '$id'  AND registrar_id = '$ledid' AND transaction_type='transaction'";
                              $resultt = $conn->query($sql);
                              $rowt = $resultt->fetch_assoc();
                              ?>
                              <?php echo $rowt['docmt']; ?>
                            </td>
                            <td>
                              <?php echo $data['status']; ?>
                            </td>

                            <td class="text-center">
                              <a href="follow-up.php?id=<?php echo base64_encode($data['invoice_no']); ?>"
                                class="btn btn-warning"><i data-feather="message-circle"></i></a>
                              <a href="ipdf.php?id=<?php echo base64_encode($data['invoice_no']); ?>" target="_blank"
                                class="btn btn-primary"><i data-feather="eye"></i></a>  
                              <a href="https://wa.me/<?php echo $data1['whatsapp_no']; ?>?text=Your Invoice No is <?php echo $data['invoice_no']; ?> Visit To download your Invoice https://radhakrishnawebsolution.com/RTO/ipdf.php?id=<?php echo base64_encode($data['invoice_no']); ?>"
                                target="_blank" class="btn btn-info"><i data-feather="send"></i></a>
                              <button class="btn btn-danger " type="submit" name="trremove"><i
                                  data-feather="x"></i></button>
                            </td>
                          </form>
                        </tr>
                        <?php
                      }
                    } else { ?>
                      <tr>
                        <td colspan="8">No data found</td>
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