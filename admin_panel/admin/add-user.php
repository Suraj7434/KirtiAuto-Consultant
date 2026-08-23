<?php
// Initialize the session


  // Include database connection file
  include('config.php'); 
  if (isset($_POST['submit'])) {
    
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string(md5($_POST['password']));
    $nameu     = $conn->real_escape_string($_POST['nameu']);
    $mobile     = $conn->real_escape_string($_POST['mobile']);
    $email     = $conn->real_escape_string($_POST['email']);
    $address     = $conn->real_escape_string($_POST['address']);
    $status     = $conn->real_escape_string($_POST['status']);
    $query  = "INSERT INTO `users`(`name`, `email`, `mobile`, `address`, `status`, `username`, `password`) 
    VALUES ('$nameu','$email','$mobile','$address','$status','$username','$password')";
    if ($result = $conn->query($query)) {
      header("Location:user.php");
      die();
    }else{
      $errorMsg  = "You are not Registred..Please Try again";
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
                  <?php if (isset($errorMsg)) { ?>
                   <div class="alert alert-danger alert-dismissible">
                   <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?php echo $errorMsg; ?>
                   </div>
                  <?php } ?>
                <form action="" method="POST" >
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Name</label>
                      <input type="text" class="form-control" name="nameu" placeholder="Enter Name" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Mobile</label>
                      <input type="phone" class="form-control" name="mobile" placeholder="Enter Mobile" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Email</label>
                      <input type="email" class="form-control" name="email" placeholder="Enter Email" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Address</label>
                      <input type="text" class="form-control" name="address" placeholder="Enter Username" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Username</label>
                      <input type="text" class="form-control" name="username" placeholder="Enter Agency" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Password</label>
                      <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="inputState">Status</label>
                        <select id="inputState" class="form-control" name="status" required>
                          <option>Active</option>
                          <option>Deactive</option>
                        </select>
                      </div>
                  </div>
                    <button class="btn btn-primary  col-md-2" type="submit" name="submit">Submit</button> 
                    <a href="user.php " class="btn btn-outline-danger">Cancel</a>
                </form>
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







       