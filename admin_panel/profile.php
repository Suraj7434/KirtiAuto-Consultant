<?php
include('header.php');
?>
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-8">
          <div class="card" style="background-color: transparent;">
            <div class="card-header">
              <h4>Profile</h4>
            </div>
            <div class="card-body">
              <form method="POST" action="" enctype="multipart/form-data">
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM users WHERE register_id = '$ledid'");
                while ($dataled = $sql->fetch_assoc()) {
                ?>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="inputID">ID</label>
                      <input type="text" class="form-control" id="inputID" value="<?php echo $dataled['register_id']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputUsername">Username</label>
                      <input type="text" class="form-control" id="inputUsername" value="<?php echo $dataled['username']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputName">Name</label>
                      <input type="text" class="form-control" id="inputName" value="<?php echo $dataled['name']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputEmail">Email Id</label>
                      <input type="text" class="form-control" id="inputEmail" value="<?php echo $dataled['email']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputMobile">Mobile</label>
                      <input type="text" class="form-control" id="inputMobile" value="<?php echo $dataled['mobile']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputStatus">Status</label>
                      <input type="text" class="form-control" id="inputStatus" value="<?php echo $dataled['status']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-12">
                      <label for="inputAddress">Address</label>
                      <input type="text" class="form-control" id="inputAddress" value="<?php echo $dataled['address']; ?>" readonly>
                    </div>
                  </div>
                <?php
                }
                ?>
                <a href="update-profile.php" class="btn btn-success">Update</a>
                <a href="index.php" class="btn btn-outline-danger">Cancel</a>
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
</html>
