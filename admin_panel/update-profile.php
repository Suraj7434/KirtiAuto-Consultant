
<?php
include('header.php');

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {

  $id = $_POST['id'];
  $user = $_POST['username'];
  $name =  $_POST['name'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $address = $_POST['address'];



	// Get all the submitted data from the form
	 $sql = "UPDATE `users` SET 
	 `username`='$user',
	 `name`='$name',
	 `email`='$email',
	 `mobile`='$mobile',
	 `address`='$address',
	 `username`='$user' WHERE register_id = '$id'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("Profile Updated successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'profile.php'; </script>";
	} else {
		echo '<script>alert("Fail To Upload!")</script>';
	}
}
 
?>

      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-8">
                <div class="card" style="background-color: transparent;">
                  <div class="card-header">
                    <h4>Update Profile</h4>
                  </div>
                  <div class="card-body">
                    <?php
                    $sql = mysqli_query($conn, "SELECT * From  users where register_id = '$ledid'");

                    while ($dataled = $sql->fetch_assoc()){
                    ?>
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                  <div class="form-group col-md-6">
                      <label for="inputAddress">ID</label>
                      <input type="text" class="form-control" name="id" id="inputAddress" value="<?php echo $dataled['register_id']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Username</label>
                      <input type="text" class="form-control" name="username" id="inputAddress" value="<?php echo $dataled['username']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Name</label>
                      <input type="text" class="form-control" name="name" id="inputAddress" value="<?php echo $dataled['name']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Email Id</label>
                      <input type="text" class="form-control" name="email" id="inputAddress" value="<?php echo $dataled['email']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Mobile</label>
                      <input type="text" class="form-control" name="mobile" id="inputAddress" value="<?php echo $dataled['mobile']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Status</label>
                      <input type="text" class="form-control" name="status" id="inputAddress" value="<?php echo $dataled['status']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-12">
                      <label for="inputAddress">Address</label>
                      <input type="text" class="form-control" name="address" id="inputAddress" value="<?php echo $dataled['address']; ?>" required>
                    </div>
                    
                    </div>
                    <button type="submit" name="upload" class="btn btn-primary">Submit</button> 
                    <a href="profile.php " class="btn btn-outline-danger">Cancel</a>
                 
                </form>
                  </div>
                 <?php
                  }
                 ?>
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