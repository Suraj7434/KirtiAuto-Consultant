<?php


include ('header.php');
$interval = '10';

if (isset($_GET['interval'])) {
  $interval = $_GET['interval'];
  $doc = $_GET['doc'];
}


$doc = $_GET['doc'];

$sql = "SELECT * 
FROM customer_vehicle 
WHERE 
    (
        $doc < CURDATE() 
        OR $doc <= DATE_ADD(CURDATE(), INTERVAL $interval DAY)
    )
    AND $doc != 'N/A'
    AND registrar_id = '$ledid'";
$result = $conn->query($sql);

?>

<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Document Details</h4>
            </div>
            <div class="card-body">
              <form method="get">
                <div class="form-group col-md-4">
                  <label for="interval" class="form-label">Select Interval</label>
                  <select name="interval" id="interval" onchange="this.form.submit()" class="form-control">
                    <option value="10" <?php if ($interval == '10')
                      echo 'selected'; ?>>10 days</option>
                    <option value="15" <?php if ($interval == '15')
                      echo 'selected'; ?>>15 days</option>
                    <option value="30" <?php if ($interval == '30')
                      echo 'selected'; ?>>30 days</option>
                      <option value="60" <?php if ($interval == '60')
                      echo 'selected'; ?>>60 days</option>
                      <option value="90" <?php if ($interval == '90')
                      echo 'selected'; ?>>90 days</option>

                  </select>
                  <input type="hidden" name="doc" value="<?php echo $doc; ?>">
                </div>
              </form>
              <div class="table-responsive">
                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Company Name</th>
                      <th>Mobile</th>
                      <th>Vehicle No</th>
                      <th>Expire Date</th>
                      <th style="width: 10%;">
                          <?php
                          if($doc == 'insurance_expiry_date') {
       $dc = 'INSURANCE';
     } elseif($doc == 'permit_expiry_date') {
         $dc = 'PERMIT';
     } elseif($doc == 'road_tax_expiry_date') {
         $dc = 'ROAD TAX';
     } elseif($doc == 'vehicle_fitness_expiry_date') {
         $dc = 'FITNESS CERTIFICATE';
     } elseif($doc == 'national_permit_expiry_date') {
            $dc = 'NATIONAL PERMIT';
     } elseif($doc == 'professional_tax') {
            $dc = 'PROFESSIONAL TAX';
     } elseif($doc == 'puc_expiry_date') {
            $dc = 'PUC CERTIFICATE';
     } elseif($doc == 'environment_tax_expiry_date') {
            $dc = 'GREEN TAX';
     }else{
        $dc = 'Document';
     }?>
                          <?php echo  $dc;?></th>
                      <th style="width: 12%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {

                      while ($data = mysqli_fetch_assoc($result)) {
                        $cid = $data['cust_id'];
                        $sql = "SELECT * FROM `customer_registration` WHERE cust_id = '$cid'";
                        $resultv = $conn->query($sql);
                        while ($rowv = $resultv->fetch_assoc()) {
                          ?>

                          <tr>
                            <td>
                              <?php echo $data['cust_id']; ?>
                            </td>
                            <td><?php echo $rowv['company_name']; ?></td>
                            <?php
                            $cid = $data['cust_id'];
                            $sql = "SELECT * FROM `customer_registration` WHERE cust_id = '$cid'";
                            $resultv = $conn->query($sql);
                            $rowv = $resultv->fetch_assoc();
                            ?>
                            <td>
                              <div>
                                <?php echo $rowv['mobile']; ?>
                              </div>
                            </td>
                            <td>
                              <?php echo $data['vehicle_no']; ?>
                            </td>
                            <td>
                              <?php echo $data[$doc]; ?>
                            </td>
                            <td>
    <?php
    $today = date('Y-m-d');
    $docDate = $data[$doc];

    // Calculate the date intervals
    $date10Days = date('Y-m-d', strtotime('+10 days'));
    $date15Days = date('Y-m-d', strtotime('+15 days'));
    $date30Days = date('Y-m-d', strtotime('+30 days'));
    $date60Days = date('Y-m-d', strtotime('+60 days'));
    $date90Days = date('Y-m-d', strtotime('+90 days'));

    // Initialize status variable
    $status = '';

    if ($docDate < $today) {
        $status = 'Expired';
        echo '<span class="badge badge-danger">Expired</span>';
    } elseif ($docDate <= $date10Days) {
        $status = 'Expiring within 10 days';
        echo '<span class="badge badge-danger">Expiring within 10 days</span>';
    } elseif ($docDate <= $date15Days) {
        $status = 'Expiring within 15 days';
        echo '<span class="badge badge-warning">Expiring within 15 days</span>';
    } elseif ($docDate <= $date30Days) {
        $status = 'Expiring within 30 days';
        echo '<span class="badge badge-success">Expiring within 30 days</span>';
    } elseif ($docDate <= $date60Days) {
        $status = 'Expiring within 60 days';
        echo '<span class="badge badge-success">Expiring within 60 days</span>';
    } elseif ($docDate <= $date90Days) {
        $status = 'Expiring within 90 days';
        echo '<span class="badge badge-success">Expiring within 90 days</span>';
    } else {
        $status = 'Valid';
        echo '<span class="badge badge-success">Valid</span>';
    }
    ?>
</td>
<td>
    <a href="update-vehicle.php?id=<?php echo base64_encode($data['unique_id']); ?>" class="btn btn-primary table-btn"><i data-feather="edit"></i></a>
    <?php
    if($doc == 'insurance_expiry_date') {
       $dc = 'INSURANCE';
     } elseif($doc == 'permit_expiry_date') {
         $dc = 'PERMIT';
     } elseif($doc == 'road_tax_expiry_date') {
         $dc = 'ROAD TAX';
     } elseif($doc == 'vehicle_fitness_expiry_date') {
         $dc = 'FITNESS CERTIFICATE';
     } elseif($doc == 'national_permit_expiry_date') {
            $dc = 'NATIONAL PERMIT';
     } elseif($doc == 'professional_tax') {
            $dc = 'PROFESSIONAL TAX';
     } elseif($doc == 'puc_expiry_date') {
            $dc = 'PUC CERTIFICATE';
     } elseif($doc == 'environment_tax_expiry_date') {
            $dc = 'GREEN TAX';
     }else{
        $dc = 'Document';
     }
    
    
    $companyName = $rowv['company_name'];
    $mobile = urlencode($rowv['whatsapp_no']);
    $vehicleNo = urlencode($data['vehicle_no']);
    $expiryDate = urlencode($docDate);

    $message = "Hello $companyName, 
Your $dc of Vehicle No. $vehicleNo has $status on $expiryDate. 
Please get it renewed immediately to avoid further penal actions. 
Thanks. 

MANISH MOTORS 
(Sourabh Shinde)
Market Yard Pune
Contact:- 7276393539";

    $encodedMessage = urlencode($message);

    $whatsappUrl = "https://wa.me/91$mobile?text=$encodedMessage";
    ?>

    <a href="<?php echo $whatsappUrl; ?>" target="_blank" class="btn btn-success">
        <i data-feather="send"></i>
    </a>
</td>

                          </tr>
                          <?php
                        }
                      }
                    } else {
                      ?>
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
include ('footer.php');
?>
</div>
</div>
<!-- General JS Scripts -->
<script src="assets/js/app.min.js"></script>
<!-- JS Libraies -->
<!-- Page Specific JS File -->
<script src="assets/bundles/datatables/datatables.min.js"></script>
<script src="assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/bundles/datatables/export-tables/dataTables.buttons.min.js"></script>
<script src="assets/bundles/datatables/export-tables/buttons.flash.min.js"></script>
<script src="assets/bundles/datatables/export-tables/jszip.min.js"></script>
<script src="assets/bundles/datatables/export-tables/pdfmake.min.js"></script>
<script src="assets/bundles/datatables/export-tables/vfs_fonts.js"></script>
<script src="assets/bundles/datatables/export-tables/buttons.print.min.js"></script>
<script src="assets/js/page/datatables.js"></script>
<!-- Template JS File -->
<script src="assets/js/scripts.js"></script>
<!-- Custom JS File -->
<script src="assets/js/custom.js"></script>
</body>


<!-- export-table.html  21 Nov 2019 03:56:01 GMT -->

</html>