<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedleader"]) || $_SESSION["loggedleader"] !== true){
    header("location: login.php");
    exit;
}
$lead = $_SESSION['loggedleader'];

include('config.php');

$id = $_GET['id'];
$sql = "SELECT * FROM users where id ='$id'";
$result = $conn->query($sql);


error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {


  $name =  $_POST['name'];
  $username = $_POST['username'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $agency = $_POST['agency'];
  $leader = $_POST['leader'];
  $address = $_POST['address'];
  $status = $_POST['status'];



	// Get all the submitted data from the form
	 $sql = "UPDATE `users` SET 
     `username`='$username',
     `name`='$name',
     `email`='$email',
     `mobile`='$mobile',
     `leader`='$leader',
     `agency`='$agency',
     `address`='$address',
     `status`='$status' WHERE id = '$id'";

	// Execute query

	// Now let's move the uploaded image into the folder: image
	if (mysqli_query($conn, $sql)) {
    echo '<script>alert("User Updated successfully!")</script>';
    
  echo "<script type='text/javascript'> document.location = 'user.php'; </script>";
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
                    <h4>Add User</h4>
                  </div>
                  <div class="card-body">
                  <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 

                            ?>
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Name</label>
                      <input type="text" class="form-control" name="name" id="inputAddress" value="<?php echo $data['name']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Username</label>
                      <input type="text" class="form-control" name="username" id="inputAddress" value="<?php echo $data['username']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Mobile</label>
                      <input type="text" class="form-control" name="mobile" id="inputAddress" value="<?php echo $data['mobile']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Email</label>
                      <input type="email" class="form-control" name="email" id="inputAddress" value="<?php echo $data['email']; ?>" required>
                    </div>
                      <?php 

                            $sql = mysqli_query($conn, "SELECT * From  leaders where id = '$lead'");

                                while ($dataled = $sql->fetch_assoc()){
                            ?>
                        
                        <div class="form-group col-md-6">
                      <label for="inputAddress">Agency</label>
                      <input type="text" class="form-control" name="agency" id="inputAddress" value="<?php echo $dataled['agency']; ?>" readonly>
                    </div>
                      <div class="form-group col-md-6">
                      <label for="inputAddress">Leader</label>
                      <input type="text" class="form-control" name="leader" id="inputAddress" value="<?php echo $dataled['name']; ?>" readonly>
                    </div>
                    <?php
                            } ?>
                      <div class="form-group col-md-6">
                      <label for="inputAddress">Address</label>
                      <input type="text" class="form-control" name="address" id="inputAddress" value="<?php echo $data['address']; ?>" required>
                    </div>
                      <div class="form-group col-md-6">
                        <label for="inputState">State</label>
                        <select id="inputState" class="form-control" name="status" required>
                          <option>Active</option>
                          <option>Deactive</option>
                        </select>
                      </div>
                    </div>
                    <button class="btn btn-primary  col-md-2" type="submit" name="upload">Submit</button> 
                    <a href="vehicle.php " class="btn btn-outline-danger">Cancel</a>
                 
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