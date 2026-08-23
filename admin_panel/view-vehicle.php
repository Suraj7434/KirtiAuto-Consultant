<?php
include('header.php');
$id = base64_decode($_GET['id']);

error_reporting(0);

if (isset($_POST['add-doc'])) {
    $cid = $_POST['cust_id'];
    $docname = $_POST['docname'];
    $vehicle = $_POST['vehicle_no'];
    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];

    $sql = "SELECT folder_name FROM customer_registration WHERE cust_id = '$cid'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $folName = $row['folder_name'];

    $sql1 = "SELECT folder_name FROM customer_vehicle WHERE unique_id = '$id'";
    $result1 = mysqli_query($conn, $sql1);
    $row1 = mysqli_fetch_assoc($result1);
    $folName1 = $row1['folder_name'];

    $folder = 'documents/' . $folName . '/' . $folName1 . '/' . $filename;

    $sql = "INSERT INTO `customer_documents` (`cust_id`, `unique_id`, `vehicle_id`, `document_name`, `document_file`, `doc_type`, `status`) 
            VALUES ('$cid', '$id', '$vehicle', '$docname', '$filename', 'Vehicle', 'Active')";
    mysqli_query($conn, $sql);

    if (move_uploaded_file($tempname, $folder)) {
        echo "<script>alert('Document Added Successfully ' . $vehicle);</script>";
        echo "<script>window.location.href='view-vehicle.php?id=" . base64_encode($id) . "';</script>";
    } else {
        echo "Failed to upload image";
    }
}

if (isset($_POST['doc-delete'])) {
    $did = $_POST['id'];
    
    // Fetch the document file name before deleting the record
    $filename_query = "SELECT document_file, cust_id, unique_id FROM customer_documents WHERE id='$did'";
    $filename_result = mysqli_query($conn, $filename_query);

    if ($filename_result) {
        $filename_row = mysqli_fetch_assoc($filename_result);
        $filename = $filename_row['document_file'];
        $cust_id = $filename_row['cust_id'];
        $unique_id = $filename_row['unique_id'];

        $sql = "SELECT folder_name FROM customer_registration WHERE cust_id = '$cust_id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $folName = $row['folder_name'];

        $sql1 = "SELECT folder_name FROM customer_vehicle WHERE unique_id = '$unique_id'";
        $result1 = mysqli_query($conn, $sql1);
        $row1 = mysqli_fetch_assoc($result1);
        $folName1 = $row1['folder_name'];

        // Delete the record from the database
        $delete_query = "DELETE FROM customer_documents WHERE id='$did'";
        if (mysqli_query($conn, $delete_query)) {
            // Delete the corresponding document file from the folder
            $folder_path = 'documents/' . $folName . '/' . $folName1 . '/';
            $file_path = $folder_path . $filename;

            if (file_exists($file_path)) {
                if (unlink($file_path)) {
                    echo "<script>alert('Vehicle Deleted Successfully');</script>";
                    echo "<script>window.location.href='view-vehicle.php?id=".base64_encode($id)."';</script>";
                } else {
                    echo "Error deleting document file.";
                }
            } else {
                echo "Document file not found.";
            }
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    } else {
        echo "Error fetching document details: " . mysqli_error($conn);
    }
}


?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
                <div class="row">
                        <div class="col-8">
                            <div class="card"  style="background-color: transparent;">
                            <?php
                                    $query = "SELECT * FROM customer_vehicle where unique_id = '$id'";
                                    $result = mysqli_query($conn, $query);
                                    
                                        if (mysqli_num_rows($result) >   0) {

                                        while($data = mysqli_fetch_assoc($result)) { 

                                            ?>
                                <form method="POST" action="" enctype="multipart/form-data">
                                <div class="card-header">
                                    <h4>Vehicle Details</h4>
                                    <a href="update-vehicle.php?id=<?php echo base64_encode($id); ?>" class="btn btn-primary">Update Vehicle</a>&nbsp;&nbsp;    
                                    <a href="view-customer.php?id=<?php echo base64_encode($data['cust_id']); ?>" class="btn btn-warning">Back</a>
                                </div>
                                <div class="card-body">
                                    <div class="form-row">
                                   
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
                                            <input type="text" class="form-control" name="date1" id="inputAddress" value="<?php echo $data['vehicle_fitness_expiry_date']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">Insurance Date</label>
                                            <input type="text" class="form-control" name="date2" id="inputAddress" value="<?php echo $data['insurance_expiry_date']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">PermitDate</label>
                                            <input type="text" class="form-control" name="date4" id="inputAddress" value="<?php echo $data['permit_expiry_date']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">Road Tax Date</label>
                                            <input type="text" class="form-control" name="date6" id="inputAddress" value="<?php echo $data['road_tax_expiry_date']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">National Permit Date</label>
                                            <input type="text" class="form-control" name="date7" id="inputAddress" value="<?php echo $data['national_permit_expiry_date']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">PUC Date</label>
                                            <input type="text" class="form-control" name="date8" id="inputAddress" value="<?php echo $data['puc_expiry_date']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">Professional Tax</label>
                                            <input type="text" class="form-control" name="prof" id="inputAddress" value="<?php echo $data['professional_tax']; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-3">
                                        <label for="inputAddress">Environment Tax</label>
                                            <input type="text" class="form-control" name="date9" id="inputAddress" value="<?php echo $data['environment_tax_expiry_date']; ?>" readonly>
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
                        <div class="col-4">
                            <div class="card"   style="background-color: transparent;">
                                <div class="card-header">
                                    <h4>Add Document Details</h4>
                                    <button class="btn btn-info" type="submit" name="add-doc"><i class="fa fa-arrow-up"></i> Upload</button>
                                </div>
                                <div class="card-body" style="padding-bottom: 0px;">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                        <label for="inputAddress"  style="color: black;">Document Name</label>
                                            <input type="text" class="form-control" name="docname" id="inputAddress" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                        <label for="inputAddress"  style="color: black;">Upload Document</label>
                                            <input type="file" class="form-control" name="uploadfile" id="inputAddress" required>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                                <div class="card-header" style="padding-top: 0px;">
                                    <h4>Document Details</h4>
                                </div>
                                <div class="card-body">
                                <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                    <tr>
                                        <th  style="color: black;">Document Name</th>
                                        <th  style="color: black;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $query = "SELECT * FROM customer_documents where unique_id='$id' AND doc_type='Vehicle'";
                                    $result = mysqli_query($conn, $query);
                                                        
                                    if (mysqli_num_rows($result) >   0) {

                                    while($data = mysqli_fetch_assoc($result)) { 

                                        ?>
                                    <tr>
                                        <td><?php echo $data['document_name']; ?></td>
                                        
                                        <td>
                                        <?php
                                        $sql = "SELECT * FROM customer_vehicle WHERE unique_id='$id'";
                                        $result1 = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result1); 
                                        $cust_id = $row['cust_id'];
                                        $folName = $row['folder_name'];

                                        $sql = "SELECT * FROM customer_registration WHERE cust_id='$cust_id'";
                                        $result2 = mysqli_query($conn, $sql);
                                        $row2 = mysqli_fetch_assoc($result2);
                                        $folName2 = $row2['folder_name'];
                                        ?>   
                                        <a href="documents/<?php echo $folName2; ?>/<?php echo $folName; ?>/<?php echo $data['document_file']; ?>" target="_blank" class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                        <form method="POST" action="" style="display:inline-block;">
                                        <input type="hidden" name="id" value="<?php echo $data['ID']; ?>">
                                        <button type="submit" name="doc-delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash"></i></button>
                                        </form>
                                        </td>
                                    </tr>
                                    <?php
                                        }} else { ?>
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