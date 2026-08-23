<?php
include('header.php');

$id = base64_decode($_GET['id']);
error_reporting(0);

// Assuming you have already established the database connection in your `header.php` or elsewhere.
// If not, you should include the database connection file here
// include('db_connection.php');

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {
    $camptype = mysqli_real_escape_string($conn, $_POST['camptype']);
    $campname = mysqli_real_escape_string($conn, $_POST['campname']);
    $custname = mysqli_real_escape_string($conn, $_POST['custname']);
    $driving_license = mysqli_real_escape_string($conn, $_POST['driving_license']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $query = "UPDATE customer_registration SET company_type = '$camptype', company_name = '$campname', customer_name = '$custname', driving_license = '$driving_license', whatsapp_no = '$whatsapp', mobile = '$mobile', email_id = '$email', address = '$address' WHERE registrar_id = '$ledid' AND cust_id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Customer Updated Successfully');</script>";
        echo "<script>window.location.href='view-customer.php?id=" . base64_encode($id) . "';</script>";
    } else {
        $msg = "Failed to Update Customer";
    }
}
?>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <?php
                    $query = "SELECT * FROM customer_registration WHERE registrar_id = '$ledid' AND cust_id = '$id'";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                    ?>
                            <div class="card" style="background-color: transparent;">
                                <div class="card-header">
                                    <h4>Customer Registration</h4>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="" enctype="multipart/form-data" id="expiry-form">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="camptype">Company Type</label>
                                                <select id="camptype" class="form-control" name="camptype" required>
                                                    <option value="<?php echo $data['company_type']; ?>"><?php echo $data['company_type']; ?></option>
                                                    <option value="Proprietorship">Proprietorship</option>
                                                    <option value="Individual">Individual</option>
                                                    <option value="Partnership">Partnership</option>
                                                    <option value="Private Limited">Private Limited</option>
                                                    <option value="Public Limited">Public Limited</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-5">
                                                <label for="campname">Company Name</label>
                                                <input type="text" class="form-control" name="campname" id="campname" placeholder="Enter Company Name" required value="<?php echo $data['company_name']; ?>">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="custname">Customer Name</label>
                                                <input type="text" class="form-control" name="custname" id="custname" placeholder="Enter Name here" required value="<?php echo $data['customer_name']; ?>">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="driving_license">Driving License</label>
                                                <input type="text" class="form-control" name="driving_license" id="driving_license" placeholder="Enter DL here" value="<?php echo $data['driving_license']; ?>">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="whatsapp">Whatsapp No</label>
                                                <input type="text" class="form-control" name="whatsapp" id="whatsapp" placeholder="Enter whatsapp no here" required value="<?php echo $data['whatsapp_no']; ?>">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="mobile">Mobile</label>
                                                <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter mobile here" required value="<?php echo $data['mobile']; ?>">
                                            </div>
                                            <div class="form-group col-md-5">
                                                <label for="email">Email</label>
                                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email here" value="<?php echo $data['email_id']; ?>">
                                            </div>
                                            <div class="form-group col-md-7">
                                                <label for="address">Address</label>
                                                <input type="text" class="form-control" name="address" id="address" placeholder="Enter Address here" value="<?php echo $data['address']; ?>">
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-success" type="submit" name="upload">Next</button>
                                        <a href="customer-details.php" class="btn btn-outline-danger">Cancel</a>
                                    </form>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                    ?>
                        <div class="card">
                            <div class="card-body">
                                <p>No data found</p>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>

<!-- General JS Scripts -->
<script src="assets/js/app.min.js"></script>
<!-- JS Libraries -->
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
