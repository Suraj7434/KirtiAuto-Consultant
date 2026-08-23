<?php

include('header.php');
$id = base64_decode($_GET['id']);
error_reporting(0);

if (isset($_POST['update-vehicle'])) {
    $vehicle_no = $_POST['vehicle_no'];
    $date1 = $_POST['date1']; // Corrected from $date2
    if ($date1 == '') {
        $date1 = 'N/A';
    }
    $date2 = $_POST['date2'];
    if ($date2 == '') {
        $date2 = 'N/A';
    }
    $date3 = $_POST['date3'];
    if ($date3 == '') {
        $date3 = 'N/A';
    }
    $date4 = $_POST['date4'];
    if ($date4 == '') {
        $date4 = 'N/A';
    }
    $date5 = $_POST['date5'];
    if ($date5 == '') {
        $date5 = 'N/A';
    }
    $date6 = $_POST['date6'];
    if ($date6 == '') {
        $date6 = 'N/A';
    }
    $date9 = $_POST['date9'];
    if($date9 == ''){
        $date9 = 'N/A';
    }
    $prof = $_POST['prof'];
    if ($prof == '') {
        $prof = 'N/A';
    }
    $status = 'Active';

    // Assuming $ledid is defined somewhere in your code
    $sql = "UPDATE `customer_vehicle` SET 
            `vehicle_fitness_expiry_date`='$date1', 
            `insurance_expiry_date`='$date2',
            `permit_expiry_date`='$date3',
            `professional_tax`='$prof',
            `road_tax_expiry_date`='$date4',
            `national_permit_expiry_date`='$date5',
            `puc_expiry_date`='$date6',
            `environment_tax_expiry_date`='$date9',
            `status`='$status',
            `registrar_id`='$ledid'
            WHERE `unique_id`='$id' AND `vehicle_no`='$vehicle_no'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Vehicle details updated successfully');</script>";
        echo "<script>window.location.href='view-vehicle.php?id=" . base64_encode($id) . "';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

?>
<!-- Rest of the HTML code remains unchanged -->

    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-8">
                        <div class="card" style="background-color: transparent;">
                            <form method="POST" action="" enctype="multipart/form-data">
                                <div class="card-header">
                                    <h4>Vehicle Details</h4>
                                    <button type="submit" class="btn btn-primary" name="update-vehicle">Update Vehicle</button>
                                </div>
                                <div class="card-body">
                                    <div class="form-row">
                                        <?php
                                        $query = "SELECT * FROM customer_vehicle where unique_id = '$id'";
                                        $result = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($result) > 0) {
                                            while ($data = mysqli_fetch_assoc($result)) {
                                                ?>
                                                <div class="form-group col-md-4">
                                                    <label for="inputAddress">Customer ID</label>
                                                    <input type="text" class="form-control" name="cust_id" id="inputAddress" value="<?php echo $data['cust_id']; ?>" readonly>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label for="inputAddress">Unique ID</label>
                                                    <input type="text" class="form-control" name="unique_id" id="inputAddress" value="<?php echo $id; ?>" readonly>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label for="inputAddress">Vehicle No</label>
                                                    <input type="text" class="form-control" name="vehicle_no" id="inputAddress" value="<?php echo $data['vehicle_no']; ?>" readonly>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">Vehicle Fitness Date</label>
                                                    <input type="date" class="form-control" name="date1" id="inputAddress" value="<?php echo $data['vehicle_fitness_expiry_date']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">Insurance Date</label>
                                                    <input type="date" class="form-control" name="date2" id="inputAddress" value="<?php echo $data['insurance_expiry_date']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">Permit Date</label>
                                                    <input type="date" class="form-control" name="date3" id="inputAddress" value="<?php echo $data['permit_expiry_date']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">Road Tax Date</label>
                                                    <input type="date" class="form-control" name="date4" id="inputAddress" value="<?php echo $data['road_tax_expiry_date']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">National Permit Date</label>
                                                    <input type="date" class="form-control" name="date5" id="inputAddress" value="<?php echo $data['national_permit_expiry_date']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">PUC Date</label>
                                                    <input type="date" class="form-control" name="date6" id="inputAddress" value="<?php echo $data['puc_expiry_date']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="inputAddress">Professional Tax</label>
                                                    <input type="date" class="form-control" name="prof" id="inputAddress" value="<?php echo $data['professional_tax']; ?>">
                                                </div>
                                                <div class="form-group col-md-3">
                                        <label for="inputAddress">Environment Tax</label>
                                            <input type="date" class="form-control" name="date9" id="inputAddress" value="<?php echo $data['environment_tax_expiry_date']; ?>">
                                        </div>
                                            <?php
                                            }
                                        } else { ?>
                                            <tr>
                                                <td colspan="8">No data found</td>
                                            </tr>
                                        <?php } ?>
                                    </div>
                                </div>
                            </form>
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
  <script src="assets/bundles/datatables/datatables.min.js"></script>
  <script src="assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
  <script src="assets/bundles/jquery-ui/jquery-ui.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/forms-advanced-forms.js"></script>
  <script src="assets/js/page/datatables.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


</html>