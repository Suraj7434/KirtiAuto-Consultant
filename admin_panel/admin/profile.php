
<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedleader"]) || $_SESSION["loggedleader"] !== true){
    header("location: login.php");
    exit;
}

include('config.php');
$lead = $_SESSION['loggedleader'];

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
                    <h4>Profile</h4>
                  </div>
                  <div class="card-body">
                    <?php
                    $sql = mysqli_query($conn, "SELECT * From  superadmin where id = '$lead'");

                    while ($dataled = $sql->fetch_assoc()){
                    ?>
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                  <div class="form-group col-md-6">
                      <label for="inputAddress">ID</label>
                      <input type="text" class="form-control" name="id" id="inputAddress" value="<?php echo $dataled['id']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Username</label>
                      <input type="text" class="form-control" name="name" id="inputAddress" value="<?php echo $dataled['username']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Created At</label>
                      <input type="text" class="form-control" name="mobile" id="inputAddress" value="<?php echo $dataled['created_at']; ?>" readonly>
                    </div>
                    
                    </div>
                    <a href="update-profile.php?id='<?php echo $dataled['id']; ?>'" class="btn btn-success">Update</a>
                    <a href="index.php " class="btn btn-outline-danger">Cancel</a>
                 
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