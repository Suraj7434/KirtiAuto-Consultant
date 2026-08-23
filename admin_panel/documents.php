<?php

include 'header.php';
$sql = "SELECT * FROM transaction_documents where registrar_id = '$ledid'";
$result = $conn->query($sql);
error_reporting(0);

$msg = "";
if (isset($_POST['upload'])) {
  function generateTid()
  {
      // You can customize the prefix, separator, and starting number as needed
      global  $ledid;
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
  $name =  $_POST['tname'];
  $user =  $ledid;
  $status = 'Active';



	// Get all the submitted data from the form
	 $sql = "INSERT INTO `transaction_documents`(`T_id`, `transaction_documents`, `registrar_id`, `status`)
   VALUES ('$T_id','$name','$user','$status')";
	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Document added successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'documents.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
	}
}
error_reporting(0);

$msg = "";

if (isset($_POST['delete'])) {
  $id =  $_POST['id'];
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `transaction_documents` WHERE ID = '$id'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Transaction removed successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'documents.php'; </script>";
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