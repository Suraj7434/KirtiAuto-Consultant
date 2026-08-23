<?php

session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location:login.php");
    exit();
}
include('config.php');
$lead = $_SESSION['loggeduser'];
$sql = mysqli_query($conn, "SELECT * From  users where id = '$lead'");

 while ($dataled = $sql->fetch_assoc()){

$ledname  = $dataled['name'];
  

 }
$id = $_GET['id'];
$sql = "SELECT * FROM expenses where ID ='$id' AND user = '$ledname'";
$result = $conn->query($sql);



error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {


  $name =  $_POST['name'];
  $amount = $_POST['amount'];
  $status = $_POST['status'];



	// Get all the submitted data from the form
	 $sql = "UPDATE `expenses` SET 
     `expenses_name`='$name',
     `expenses_amount`='$amount',
     `Status`='$status' WHERE ID ='$id'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Expenses Updated successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'manage-expenses.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
	}
}
error_reporting(0);

$msg = "";

if (isset($_POST['remove'])) {
	// Get all the submitted data from the form
	 $sql = "DELETE FROM `expenses` WHERE id = '$id'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Expenses removed successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'manage-expenses.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
	}
}
?>


<?php
include('header.php');
?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Update</h4>
                  </div>
                  <div class="card-body">
                  <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 

                            ?>
                  <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                      <label for="inputName">Expenses Name</label>
                      <input type="text" name="name" class="form-control" id="inputName" value="<?php echo $data['expenses_name']; ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="inputAddress2">Expenses Amount</label>
                      <input type="text" name="amount" class="form-control" id="inputAddress2"
                      value="<?php echo $data['expenses_amount']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="inputState">State</label>
                        <select id="inputState" class="form-control" name="status" required>
                          <option>Active</option>
                          <option>Deactive</option>
                        </select>
                      </div>
                  </div>
                  <div class="card-footer">
                    <button type="submit" name="upload" class="btn btn-primary">Submit</button> 
                    <button class="btn btn-danger " type="submit" name="remove">Remove</button> 
                    <a href="manage-expenses.php " class="btn btn-outline-danger">Cancel</a>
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
  <!-- Page Specific JS File -->
  <script src="assets/js/page/forms-advanced-forms.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- forms-advanced-form.html  21 Nov 2019 03:55:08 GMT -->
</html>