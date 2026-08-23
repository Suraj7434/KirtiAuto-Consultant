<?php

include('header.php');

error_reporting(0);

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $sql = "SELECT * FROM customer_registration WHERE cust_id = ? AND registrar_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $id, $ledid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        echo "<script>alert('Failed to fetch customer details.')</script>";
    } else {
        $data = mysqli_fetch_assoc($result);
        $foldername = $data['folder_name'];
        $fold = "documents/" . $foldername;

        // Check if the folder exists
        if (is_dir($fold)) {
            // Check if the function exists before calling it
            if (function_exists('deleteFolder') && deleteFolder($fold)) {
                $sql = "DELETE FROM customer_registration WHERE cust_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $id);
                $deleteRegistration = mysqli_stmt_execute($stmt);

                $sql = "DELETE FROM customer_vehicle WHERE cust_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $id);
                $deleteVehicles = mysqli_stmt_execute($stmt);

                $sql = "DELETE FROM customer_documents WHERE cust_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $id);
                $deleteDocuments = mysqli_stmt_execute($stmt);

                if ($deleteRegistration && $deleteVehicles && $deleteDocuments) {
                    echo "<script>alert('Customer deleted successfully!')</script>";
                    echo "<script type='text/javascript'> window.location.href = 'customer-details.php'; </script>";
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



      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card"  style="background-color: transparent;">
                  <div class="card-header">
                    <h4>Customer Details</h4>
                    <a href="customer-registration.php " class="btn btn-primary">Add New Customer</a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th>
                              Cust Id
                            </th>
                            <th>Company Name</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody style="background-color: white;">
                        <?php
                        $query = "SELECT * FROM customer_registration where registrar_id = '$ledid'";
                        $result = mysqli_query($conn, $query);
                                              
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 

                            ?>
                          <tr>
                            <td>
                            <?php echo $data['cust_id']; ?>
                            </td>
                            <td><?php echo $data['company_name']; ?></td>
                            <td><?php echo $data['customer_name']; ?></td>
                            <td><?php echo $data['email_id']; ?></td>
                            <td><?php echo $data['mobile']; ?></td>
                            <td><?php echo $data['status']; ?></td>
                            
                            <td><a href="view-customer.php?id=<?php echo base64_encode($data['cust_id']); ?>" class="btn btn-success"><i class="fa fa-eye"></i></a>
                            <form method="POST" action="" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?php echo $data['cust_id']; ?>">
                            <button class="btn btn-danger" type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this item?');">
                            <i class="fa fa-trash"></i>
                          </button>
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