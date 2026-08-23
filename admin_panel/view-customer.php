<?php

include('header.php');
$id = base64_decode($_GET['id']);
$query = "SELECT * FROM customer_registration where registrar_id = '$ledid' AND cust_id = '$id'";
$result = mysqli_query($conn, $query);


error_reporting(0);

if(isset($_POST['add-vehicle'])){
    function generateuniqid()
 {
     // You can customize the prefix, separator, and starting number as needed
     // Connect to MySQL database
     include('config.php');
     global  $id;
     $sql = "SELECT unique_id FROM customer_registration where cust_id = '$id'";
     $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $uniid = $row['unique_id'];
     $separator = '-'; // Separator between prefix and number
 
     
 
     // Fetch the current starting number from the database
     $query = "SELECT unique_no from customer_registration where cust_id ='$id'";
     $result = $conn->query($query);
     $row = $result->fetch_assoc();
     $startNumber = $row['unique_no'];
 
     // Generate the quotation number by combining prefix, separator, year, and the incremented number
     $Uniqid = $uniid . $separator . $startNumber;
 
     // Update the starting number for the next quotation number
     $startNumber++;
     $query = "UPDATE customer_registration SET unique_no = ? where cust_id ='$id'"; // Update the start_number where id is 1
     $stmt = $conn->prepare($query);
     $stmt->bind_param('i', $startNumber); // 'i' indicates an integer parameter
     $stmt->execute();
 
     // Check for database update errors
     if ($stmt->error) {
         die('Error updating quotation number: ' . $stmt->error);
     }
 
     // Close database connection
     $stmt->close();
     $conn->close();
 
     return $Uniqid;
 }
 $sql = "SELECT folder_name FROM customer_registration where cust_id = '$id'";
     $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $folName = $row['folder_name'];
    $unique_id = generateuniqid();
    $vehicle_no = $_POST['vehicle_no'];
    $date2 = $_POST['date2'];
    if($date2 == ''){
        $date2 = 'N/A';
    }
    $date3 = $_POST['date3'];
    if($date3 == ''){
        $date3 = 'N/A';
    }
    $date4 = $_POST['date4'];
    if($date4 == ''){
        $date4 = 'N/A';
    }
    $date5 = $_POST['date5'];
    if($date5 == ''){
        $date5 = 'N/A';
    }
    $date6 = $_POST['date6'];
    if($date6 == ''){
        $date6 = 'N/A';
    }
    $date8 = $_POST['date8'];
    if($date8 == ''){
        $date8 = 'N/A';
    }
    $date9 = $_POST['date9'];
    if($date9 == ''){
        $date9 = 'N/A';
    }
    $prof = $_POST['prof'];
    if($prof == ''){
        $prof = 'N/A';
    }
    $status = 'Active';
    $folderName = str_replace(' ', '_', $vehicle_no);
    // Specify the path where the folder should be created (assuming a folder named 'documents' in the current directory)
    $path = 'documents/' . $folName .'/' . $folderName;

    $sql = "INSERT INTO `customer_vehicle`(`unique_id`, `cust_id`, `vehicle_no`, `vehicle_fitness_expiry_date`, `insurance_expiry_date`, `permit_expiry_date`, `professional_tax`, `road_tax_expiry_date`, `national_permit_expiry_date`, `puc_expiry_date`,`environment_tax_expiry_date`, `folder_name`, `status`, `registrar_id`) 
    VALUES ('$unique_id','$id','$vehicle_no','$date2','$date3','$date4','$prof','$date6','$date5','$date8','$date9','$folderName','$status','$ledid')";
     if ( mysqli_query($conn, $sql)){

    if (!file_exists($path)) {
        // Create the folder
           if (mkdir($path, 0777, true)) { // Set appropriate permissions (0777) and allow recursive creation of subdirectories
            
            echo "<script>alert('Vehicle Added Successfully');</script>";
            echo "<script>window.location.href='view-customer.php?id=".base64_encode($id)."';</script>";
          } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
          }
        
        } else {
            echo "Unable to create the folder '" . $folderName . "'. Check file permissions or path validity.";
        }
    } else {
        echo "Folder '" . $folderName . "' already exists.";
    }
}


if(isset($_POST['add-doc'])){
    function generatedocid()
    {
        // You can customize the prefix, separator, and starting number as needed
        // Connect to MySQL database
        include('config.php');
        global  $id;
        $sql = "SELECT unique_id FROM customer_registration where cust_id = '$id'";
        $result = mysqli_query($conn, $sql);
           $row = mysqli_fetch_assoc($result);
           $uniid = $row['unique_id'];
        $separator = '-'; // Separator between prefix and number
    
        
    
        // Fetch the current starting number from the database
        $query = "SELECT doc_no from customer_registration where cust_id ='$id'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
        $startNumber = $row['doc_no'];
    
        // Generate the quotation number by combining prefix, separator, year, and the incremented number
        $Docid = $uniid . $separator . $startNumber;
    
        // Update the starting number for the next quotation number
        $startNumber++;
        $query = "UPDATE customer_registration SET doc_no = ? where cust_id ='$id'"; // Update the start_number where id is 1
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $startNumber); // 'i' indicates an integer parameter
        $stmt->execute();
    
        // Check for database update errors
        if ($stmt->error) {
            die('Error updating quotation number: ' . $stmt->error);
        }
    
        // Close database connection
        $stmt->close();
        $conn->close();
    
        return $Docid;
    }
    $sql = "SELECT folder_name FROM customer_registration where cust_id = '$id'";
     $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $folName = $row['folder_name'];
        
    $doc_no = generatedocid();
    $docname = $_POST['docname'];

  $filename = $_FILES["uploadfile"]["name"];
  $tempname = $_FILES["uploadfile"]["tmp_name"];
  $folder = 'documents/' . $folName . '/' . $filename;

    $sql = "INSERT INTO `customer_documents`(`cust_id`, `unique_id`,`document_name`, `document_file`, `doc_type`, `status`) 
    VALUES ('$id','$doc_no','$docname','$filename','Customer','Active')";
    mysqli_query($conn, $sql);
    if(move_uploaded_file($tempname, $folder)){
        echo "<script>alert('Document Added Successfully');</script>";
        echo "<script>window.location.href='view-customer.php?id=".base64_encode($id)."';</script>";
    }else{
        echo "Failed to upload image";
    }
}

if (isset($_POST['doc-delete'])) {
    $did = $_POST['id'];
    
    // Fetch the document details before deleting the record
    $document_query = "SELECT document_file, cust_id, unique_id FROM customer_documents WHERE id='$did'";
    $document_result = mysqli_query($conn, $document_query);

    if ($document_result) {
        $document_row = mysqli_fetch_assoc($document_result);
        $filename = $document_row['document_file'];
        $cust_id = $document_row['cust_id'];

        // Fetch customer folder name
        $folder_query = "SELECT folder_name FROM customer_registration WHERE cust_id = '$cust_id'";
        $folder_result = mysqli_query($conn, $folder_query);

        if ($folder_result) {
            $folder_row = mysqli_fetch_assoc($folder_result);
            $customer_folder = $folder_row['folder_name'];

            // Delete the record from the database
            $delete_query = "DELETE FROM customer_documents WHERE id='$did'";
            
            if (mysqli_query($conn, $delete_query)) {
                // Delete the corresponding document file from the customer's folder
                $folder_path = 'documents/' . $customer_folder . '/';
                $file_path = $folder_path . $filename;

                if (file_exists($file_path)) {
                    if (unlink($file_path)) {
                        echo "<script>alert('Document Deleted Successfully');</script>";
                        echo "<script>window.location.href='view-customer.php?id=".base64_encode($cust_id)."';</script>";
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
            echo "Error fetching folder details: " . mysqli_error($conn);
        }
    } else {
        echo "Error fetching document details: " . mysqli_error($conn);
    }
}


error_reporting(0);

if (isset($_POST['vehicle-delete'])) {
    $id =base64_decode($_GET['id']);
    $vid = $_POST['vid'];   

    $sql = "SELECT * FROM customer_registration WHERE cust_id = ? AND registrar_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $id, $ledid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $sql = "SELECT * FROM customer_vehicle WHERE unique_id = ? AND registrar_id = ?";
    $stmt1 = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt1, "ss", $vid, $ledid);
    mysqli_stmt_execute($stmt1);
    $result1 = mysqli_stmt_get_result($stmt1);



    if (!$result) {
        echo "<script>alert('Failed to fetch customer details.')</script>";
    } else {
        $data = mysqli_fetch_assoc($result);
        $data1 = mysqli_fetch_assoc($result1);
        $vehicle_id = $data1['vehicle_id'];
        $foldername = $data['folder_name'];
        $foldername1 = $data1['folder_name'];
        $fold = "documents/" . $foldername. "/" . $foldername1;

        // Check if the folder exists
        if (is_dir($fold)) {
            // Check if the function exists before calling it
            if (function_exists('deleteFolder') && deleteFolder($fold)) {

                $sql = "DELETE FROM customer_vehicle WHERE unique_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $vid);
                $deleteVehicles = mysqli_stmt_execute($stmt);

                $sql = "DELETE FROM customer_documents WHERE vehicle_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $vid);
                $deleteDocuments = mysqli_stmt_execute($stmt);

                if ($deleteVehicles && $deleteDocuments) {
                    echo "<script>alert('Customer deleted successfully!')</script>";
                    echo "<script type='text/javascript'> window.location.href = 'view-customer.php?id=".base64_encode($id)."';</script>";
                } else {
                    echo "<script>alert('Failed to delete customer records!')</script>";
                }
            } else {
                echo "<script>alert('Failed to delete customer documents!')</script>";
            }
        } else {
            echo "<script>alert('Folder not found or already deleted!')</script>";
        }
    }
}

// Recursive function to delete a folder and its contents
function deleteFolder($folder)
{
    $files = glob($folder . '/*');

    foreach ($files as $file) {
        if (is_dir($file)) {
            deleteFolder($file);
        } else {
            unlink($file);
            if (file_exists($file)) {
                // Handle unlink failure
                error_log("Failed to delete file: $file");
            }
        }
    }

    if (rmdir($folder)) {
        return true;
    } else {
        // Handle rmdir failure
        $lastError = error_get_last();
        error_log("Failed to delete folder: $folder. Error: " . print_r($lastError, true));
        return false;
    }
}
?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
                <div class="row">
                        <div class="col-6">
                            <div class="card"  style="background-color: transparent;">
                                <div class="card-header">
                                    <h4>Customer Registration</h4>
                                    <a href="customer-details.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back</a>&nbsp;
                                    <a href="update-customer.php?id=<?php echo base64_encode($id); ?>" class="btn btn-success"><i class="fa fa-edit"></i> Update</a>
                                </div>
                                <div class="card-body">
                                    <?php
                                        if (mysqli_num_rows($result) >   0) {

                                        while($data = mysqli_fetch_assoc($result)) { 

                                            ?>
                                            <form method="POST" action="" enctype="multipart/form-data">
                                                <div class="form-row">
                                                        <div class="form-group col-md-3">
                                                            <label for="inputAddress">Unique ID</label>
                                                                <input type="text" class="form-control" name="unique_id" id="inputAddress" value="<?php echo $data['cust_id']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-5">
                                                            <label for="inputAddress">Company Name</label>
                                                                <input type="text" class="form-control" name="campname" id="inputAddress" value="<?php echo $data['company_name']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label for="inputAddress">Customer Name</label>
                                                                <input type="text" class="form-control" name="custname" id="inputAddress" value="<?php echo $data['customer_name']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label for="inputAddress">Driving License No</label>
                                                                <input type="text" class="form-control" name="dl_no" id="inputAddress" value="<?php echo $data['driving_license']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label for="inputAddress">Whatsapp No</label>
                                                                <input type="text" class="form-control" name="whatsapp" id="inputAddress" value="<?php echo $data['whatsapp_no']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label for="inputAddress">Mobile</label>
                                                                <input type="text" class="form-control" name="mobile" id="inputAddress" value="<?php echo $data['mobile']; ?>" readonly>
                                                        </div>  
                                                        <div class="form-group col-md-4">
                                                            <label for="inputAddress">Email</label>
                                                                <input type="email" class="form-control" name="email" id="inputAddress" value="<?php echo $data['email_id']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-5">
                                                            <label for="inputAddress">Address</label>
                                                                <input type="text" class="form-control" name="address" id="inputAddress" value="<?php echo $data['address']; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                                <label for="inputState">State</label>
                                                                <select id="inputState" class="form-control" name="status" >
                                                                <option>Active</option>
                                                                <option>Deactive</option>
                                                                </select>
                                                        </div>
                                                </div>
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
                        <div class="col-6">
                            <div class="card"  style="background-color: transparent;">
                                <form method="POST" action="" enctype="multipart/form-data">
                                <div class="card-header">
                                    <h4>Add Vehicle Details</h4>
                                    <button class="btn btn-danger" type="submit" name="add-vehicle"><i class="fa fa-plus"></i> Add Vehicle</button>
                                </div>
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">Vehicle No</label>
                                            <input type="text" class="form-control" name="vehicle_no" id="inputAddress" placeholder="Enter Vehicle no" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">Vehicle Fitness Date</label>
                                            <input type="date" class="form-control" name="date2" id="inputAddress">
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">Insurance Date</label>
                                            <input type="date" class="form-control" name="date3" dateformat="yyyy-mm-dd" id="date3">
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">PermitDate</label>
                                            <input type="date" class="form-control" name="date4" id="inputAddress"  >
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">Road Tax Date</label>
                                            <input type="date" class="form-control" name="date6" id="inputAddress"  >
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">National Permit Date</label>
                                            <input type="date" class="form-control" name="date5" id="inputAddress"  >
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">PUC Date</label>
                                            <input type="date" class="form-control" name="date8" id="inputAddress"  >
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">Professional Tax</label>
                                            <input type="date" class="form-control" name="prof" id="inputAddress"   >
                                        </div>
                                        <div class="form-group col-md-4">
                                        <label for="inputAddress">Environment Tax</label>
                                            <input type="date" class="form-control" name="date9" id="inputAddress"   >
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="card">
                            <div class="card-header">
                                <h4>Customer Vehicle Details</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                    <tr>
                                        <th  style="color: black;">
                                        Unique Id
                                        </th>
                                        <th  style="color: black;">Vehicle No</th>
                                        <th  style="color: black;">Status</th>
                                        <th  style="color: black;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $query = "SELECT * FROM customer_vehicle where registrar_id = '$ledid' AND cust_id = '$id'";
                                    $result = mysqli_query($conn, $query);
                                                        
                                    if (mysqli_num_rows($result) >   0) {

                                    while($data = mysqli_fetch_assoc($result)) { 

                                        ?>
                                    <tr>
                                        <td>
                                        <?php echo $data['unique_id']; ?>
                                        </td>
                                        <td><?php echo $data['vehicle_no']; ?></td>
                                        <td><?php echo $data['status']; ?></td>
                                        
                                        <td><a href="view-vehicle.php?id=<?php echo base64_encode($data['unique_id']); ?>" class="btn btn-success"><i class="fa fa-eye"></i></a>
                                        <form method="POST" action="" style="display:inline-block;">
                                        <input type="hidden" name="vid" value="<?php echo $data['unique_id']; ?>">
                                        <button type="submit" name="vehicle-delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash"></i></button>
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
                        <div class="col-4">
                            <div class="card">
                                <form method="POST" action="" enctype="multipart/form-data">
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
                                    $query = "SELECT * FROM customer_documents where cust_id='$id' AND doc_type = 'Customer' ";
                                    $result = mysqli_query($conn, $query);
                                                        
                                    if (mysqli_num_rows($result) >   0) {

                                    while($data = mysqli_fetch_assoc($result)) { 

                                        ?>
                                    <tr>
                                        <td><?php echo $data['document_name']; ?></td>
                                        
                                        <td>
                                        <?php
                                        $sql = "SELECT folder_name FROM customer_registration where cust_id = '$id'";
                                        $result1 = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($result1); 
                                        $folName = $row['folder_name'];
                                        ?>   
                                        <a href="documents/<?php echo $folName; ?>/<?php echo $data['document_file']; ?>" class="btn btn-success" target="_blank"><i class="fa fa-eye"></i></a>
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