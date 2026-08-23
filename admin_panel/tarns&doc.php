<?php

include('header.php');

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {
  function generateTid()
  {
    // You can customize the prefix, separator, and starting number as needed
    global $ledid;
    $separator = '-'; // Separator between prefix and number

    // Connect to MySQL database
    include('config.php');

    // Fetch the current starting number from the database
    $query = "SELECT transaction_no FROM users WHERE register_id = '$ledid'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $startNumber = $row['transaction_no'];

    // Generate the quotation number by combining prefix, separator, year, and the incremented number
    $Custid = $ledid . $separator . $startNumber;

    // Update the starting number for the next quotation number
    $startNumber++;
    $query = "UPDATE users SET transaction_no = ? WHERE register_id = '$ledid'";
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

    return $Custid;
  }


  $T_id = generateTiD();
  $name = $_POST['tname'];
  $user = $ledid;
  $status = 'Active';



  // Get all the submitted data from the form
  $sql = "INSERT INTO `transaction_details`(`T_id`, `transaction_name`, `registrar_id`, `status`)
   VALUES ('$T_id','$name','$user','$status')";

  // Execute query

  // Now let's move the uploaded image into the folder: image
  if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Transaction added successfully!")</script>';

    echo "<script type='text/javascript'> document.location = 'tarns&doc.php'; </script>";
  } else {
    echo '<script>alert("Fail To Upload!")</script>';
  }
}
error_reporting(0);

$msg = "";

if (isset($_POST['delete'])) {
  $id = $_POST['id'];
  // Get all the submitted data from the form
  $sql = "DELETE FROM `transaction_details` WHERE T_id = '$id'";

  // Execute query

  // Now let's move the uploaded image into the folder: image
  if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Transaction removed successfully!")</script>';

    echo "<script type='text/javascript'> document.location = 'tarns&doc.php'; </script>";
  } else {
    echo '<script>alert("Fail To Upload!")</script>';
  }
}

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['add-doc'])) {
  function generateTid()
  {
    // You can customize the prefix, separator, and starting number as needed
    global $ledid;
    $separator = '-'; // Separator between prefix and number

    // Connect to MySQL database
    include('config.php');

    // Fetch the current starting number from the database
    $query = "SELECT document_no FROM users WHERE register_id = '$ledid'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $startNumber = $row['document_no'];

    // Generate the quotation number by combining prefix, separator, year, and the incremented number
    $Custid = $ledid . $separator . $startNumber;

    // Update the starting number for the next quotation number
    $startNumber++;
    $query = "UPDATE users SET document_no = ? WHERE register_id = '$ledid'";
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

    return $Custid;
  }

  $T_id = generateTiD();
  $name = $_POST['dname'];
  $user = $ledid;
  $status = 'Active';

  $sql = "INSERT INTO `transaction_documents`(`T_id`, `transaction_documents`, `registrar_id`, `status`)
   VALUES ('$T_id','$name','$user','$status')";
  if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Document added successfully!")</script>';

    echo "<script type='text/javascript'> document.location = 'tarns&doc.php'; </script>";
  } else {
    echo '<script>alert("Fail To Upload!")</script>';
  }
}







error_reporting(0);

$msg = "";

if (isset($_POST['d-delete'])) {
  $id = $_POST['id'];
  // Get all the submitted data from the form
  $sql = "DELETE FROM `transaction_documents` WHERE ID = '$id'";

  // Execute query

  // Now let's move the uploaded image into the folder: image
  if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Document removed successfully!")</script>';

    echo "<script type='text/javascript'> document.location = 'tarns&doc.php'; </script>";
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
        <div class="col-6">
          <div class="card" style="background-color: transparent;">
            <div class="card-header">
              <h4>Transaction Details</h4>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
              <div class="card-body">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Transaction Name</label>
                    <input type="text" class="form-control" name="tname" id="inputAddress" placeholder="Enter name here" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Registrar</label>
                    <input type="text" class="form-control" name="user" id="inputAddress" value="<?php echo $ledname; ?>" readonly>
                  </div>
                </div>
                <button class="btn btn-primary" type="submit" name="upload">Submit</button>
                <a href="transaction.php" class="btn btn-outline-danger">Cancel</a>
              </div>
            </form>
          </div>

          <div class="card" style="background-color: transparent;">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th class="text-center">#</th>
                      <th>Transaction Name</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody style="background-color: white;">
                    <?php
                    $query = "SELECT * FROM transaction_details where registrar_id = '$ledid'";
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                      while ($data = mysqli_fetch_assoc($result)) {
                        $id1 = $data['T_id'];
                    ?>
                        <tr>
                          <td><?php echo $data['T_id']; ?></td>
                          <td><?php echo $data['transaction_name']; ?></td>
                          <td>
                            <div>
                              <?php echo $data['status']; ?>
                            </div>
                          </td>
                          <td>
                            <a href="update-transaction.php?id=<?php echo base64_encode($id1); ?>" class="btn btn-primary">
                              <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="" enctype="multipart/form-data">
                              <input type="hidden" name="id" value="<?php echo $data['T_id']; ?>">
                              <button type="submit" name="delete" class="btn btn-danger">
                                <i class="fas fa-trash"></i>
                              </button>
                            </form>
                          </td>
                        </tr>
                    <?php
                      }
                    } else { ?>
                      <tr>
                        <td colspan="4">No data found</td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6">
          <div class="card" style="background-color: transparent;">
            <div class="card-header">
              <h4>Transaction Documents</h4>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
              <div class="card-body">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Document Name</label>
                    <input type="text" class="form-control" name="dname" id="inputAddress" placeholder="Enter name here" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputAddress">Registrar</label>
                    <input type="text" class="form-control" name="user" id="inputAddress" value="<?php echo $ledname; ?>" readonly>
                  </div>
                </div>
                <button class="btn btn-primary" type="submit" name="add-doc">Submit</button>
                <a href="transaction.php" class="btn btn-outline-danger">Cancel</a>
              </div>
            </form>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>
                    <tr>
                      <th class="text-center">#</th>
                      <th>Transaction Documents</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody style="background-color: white;">
                    <?php
                    $sql = "SELECT * FROM transaction_documents where registrar_id = '$ledid'";
                    $result = $conn->query($sql);
                    if (mysqli_num_rows($result) > 0) {
                      while ($data = mysqli_fetch_assoc($result)) {
                        $id1 = $data['T_id'];
                    ?>
                        <tr>
                          <td><?php echo $data['T_id']; ?></td>
                          <td><?php echo $data['transaction_documents']; ?></td>
                          <td>
                            <div>
                              <?php echo $data['status']; ?>
                            </div>
                          </td>
                          <td>
                            <form method="POST" action="" enctype="multipart/form-data">
                              <a href="update-transaction-document.php?id=<?php echo base64_encode($data['T_id']); ?>" class="btn btn-primary">
                                <i class="fas fa-edit"></i>
                              </a>
                              <input type="hidden" name="id" value="<?php echo $data['ID']; ?>">
                              <button type="submit" name="d-delete" class="btn btn-danger">
                                <i class="fas fa-trash"></i>
                              </button>
                            </form>
                          </td>
                        </tr>
                    <?php
                      }
                    } else { ?>
                      <tr>
                        <td colspan="4">No data found</td>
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