<?php

include('header.php');
$query = "SELECT * FROM quotation where registrar_id = '$ledid'";
$result = mysqli_query($conn, $query);

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['trremove'])) {
  $trid = $_POST['trid'];

  // Get all the submitted data from the form
  $sql1 = "DELETE FROM `quotation_transaction` WHERE quotation_no = '$trid'";
  mysqli_query($conn, $sql1);
  $sql2 = "DELETE FROM `quotation_documents` WHERE quotation_no = '$trid'";
  mysqli_query($conn, $sql2);
  $sql3 = "DELETE FROM `quotation` WHERE quotation_no = '$trid'";

  // Execute query
  if (mysqli_query($conn, $sql3)) {
    echo '<script>alert("Removed successfully!");</script>';
    echo "<script type='text/javascript'> document.location = 'quotation.php'; </script>";
  } else {
    echo '<script>alert("Failed to delete!");</script>';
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
              <h4>Quotation Details</h4>
              <a href="customer-quotation.php" class="btn btn-primary">Create Quotation</a>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Whatsapp No</th>
                      <th>Vehicle No</th>
                      <th>Total Amount</th>
                      <th>Advance Amount</th>
                      <th>Remaining Amount</th>
                      <th>Payment Status</th>
                      <th style="width: 15%;">Edit</th>
                    </tr>
                  </thead>
                  <tbody style="background-color: white;">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                      while ($data = mysqli_fetch_assoc($result)) {
                        $cid = $data['cust_id'];
                        $id = $data['quotation_no'];
                        $sql = "SELECT * FROM `customer_registration` WHERE cust_id = '$cid'";
                        $result1 = mysqli_query($conn, $sql);
                        $data1 = mysqli_fetch_assoc($result1);
                    ?>
                    <tr>
                      <form method="POST" action="" enctype="multipart/form-data">
                        <td>
                          <?php echo $data['quotation_no']; ?>
                          <input type="hidden" name="trid" class="text-center" value="<?php echo $data['quotation_no']; ?>" readonly style="border:none;width: 100px;">
                        </td>
                        <td><?php echo $data1['customer_name']; ?></td>
                        <td><?php echo $data1['whatsapp_no']; ?></td>
                        <td><?php echo $data['vehicle_no']; ?></td>
                        <td><?php
                          $sql = "SELECT sum(transaction_amount) AS docmt from quotation_transaction where quotation_no = '$id'  AND registrar_id = '$ledid' AND transaction_type='transaction'";
                          $resultt = $conn->query($sql);
                          $rowt = $resultt->fetch_assoc();
                          $remaining = $rowt['docmt'] - $data['payment'];
                        ?>
                          <?php echo $rowt['docmt']; ?>
                        </td>
                        <td><?php echo $data['payment']; ?></td>
                        <td><?php echo $remaining; ?></td>
                        <td><?php echo $data['payment_status']; ?></td>
                        <td class="text-center">
                          <button class="btn btn-warning" type="button" onclick="window.location.href='follow-up-quotation.php?id=<?php echo base64_encode($data['quotation_no']); ?>'">
                            <i data-feather="message-circle"></i>
                          </button>
                          <button class="btn btn-primary" type="button" onclick="window.open('pdf.php?id=<?php echo base64_encode($data['quotation_no']); ?>', '_blank')">
                            <i data-feather="eye"></i>
                          </button>
                          <button class="btn btn-info" type="button" onclick="window.open('https://wa.me/<?php echo $data1['whatsapp_no']; ?>?text=Your Quotation No is <?php echo $data['quotation_no']; ?> Visit To download your quotation https://manishmotors.co.in/pdf.php?id=<?php echo base64_encode($data['quotation_no']); ?>', '_blank')">
                            <i data-feather="send"></i>
                          </button>
                          <button class="btn btn-success" type="button" onclick="window.location.href='update-transaction-quotation.php?id=<?php echo base64_encode($data['quotation_no']); ?>'">
                            <i data-feather="edit"></i>
                          </button>
                          <button class="btn btn-secondary" type="button" onclick="return confirm('Are you sure you want to generate an invoice for this item?'); window.location.href='generate-invoice_no.php?id=<?php echo base64_encode($id); ?>'">
                            <i data-feather="file-text"></i>
                          </button>
                          <button class="btn btn-danger" type="submit" name="trremove" onclick="return confirm('Are you sure you want to delete this item?');">
                            <i data-feather="x"></i>
                          </button>
                        </td>
                      </form>
                    </tr>
                    <?php
                      }
                    } else { ?>
                    <tr>
                      <td colspan="9">No data found</td>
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

<?php include('footer.php'); ?>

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
