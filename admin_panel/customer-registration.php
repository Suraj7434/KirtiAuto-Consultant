<?php
session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location: login.php");
    exit();
}

include('config.php');

$lead = $_SESSION['register_id'];
$sql = mysqli_query($conn, "SELECT * FROM users WHERE register_id = '$lead'");

while ($dataled = $sql->fetch_assoc()) {
    $ledid = $dataled['register_id'];
    $ledname = $dataled['name'];
    $ledmobile = $dataled['mobile'];
}

function generateCustid() {
    global $ledid;
    include('config.php');
    
    $separator = '-';
    $query = "SELECT register_no FROM users WHERE register_id = '$ledid'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $startNumber = $row['register_no'];
    
    $Custid = $ledid . $separator . $startNumber;
    
    $startNumber++;
    $query = "UPDATE users SET register_no = ? WHERE register_id = '$ledid'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $startNumber);
    $stmt->execute();
    
    if ($stmt->error) {
        die('Error updating quotation number: ' . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
    return $Custid;
}

error_reporting(0);

if (isset($_POST['upload'])) {
    $id = generateCustid();
    $unique_id = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 3);
    $unique_no = substr(str_shuffle('123456789'), 0, 1).'01';
    $doc_no = substr(str_shuffle('123456789'), 0, 1).'01';
    $camptype = $_POST['camptype'];
    $campname = $_POST['campname'];
    $dl = $_POST['driving_license'];
    $custname = $_POST['custname'];
    $whatsapp = $_POST['whatsapp'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $folderName = $id . '_' . str_replace(' ', '_', $campname);
    $path = 'documents/' . $folderName;

    $sql = "INSERT INTO customer_registration (cust_id, unique_id, unique_no, doc_no, customer_name, company_type, company_name, whatsapp_no, mobile, email_id, address, driving_license, folder_name, registrar_id, registrar_name, registrar_mobile, status) 
            VALUES ('$id', '$unique_id', '$unique_no', '$doc_no', '$custname', '$camptype', '$campname', '$whatsapp', '$mobile', '$email', '$address', '$dl', '$folderName', '$ledid', '$ledname', '$ledmobile', 'Active')";
    
    if (mysqli_query($conn, $sql)) {
        if (!file_exists($path)) {
            if (mkdir($path, 0777, true)) {
                echo "<script>alert('Customer Added Successfully');</script>";
                header("Location: view-customer.php?id=" . base64_encode($id));
                exit();
            } else {
                echo "Unable to create the folder '" . $folderName . "'. Check file permissions or path validity.";
            }
        } else {
            echo "Folder '" . $folderName . "' already exists.";
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<?php include('header.php'); ?>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-12">
                    <div class="card" style="background-color: transparent;">
                        <div class="card-header">
                            <h4>Customer Registration</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" enctype="multipart/form-data" id="expiry-form">
                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <label for="inputAddress">Company Type</label>
                                        <select id="inputState" class="form-control" name="camptype" required>
                                            <option>Select</option>
                                            <option value="Proprietorship">Proprietorship</option>
                                            <option value="Individual">Individual</option>
                                            <option value="Partnership">Partnership</option>
                                            <option value="Private Limited">Private Limited</option>
                                            <option value="Public Limited">Public Limited</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="inputAddress">Company Name</label>
                                        <input type="text" class="form-control" name="campname" id="inputAddress" placeholder="Enter Company Name" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inputAddress">Customer Name</label>
                                        <input type="text" class="form-control" name="custname" id="inputAddress" placeholder="Enter Name here" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inputAddress">Driving License</label>
                                        <input type="text" class="form-control" name="driving_license" id="inputAddress" placeholder="Enter DL here">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inputAddress">Whatsapp No</label>
                                        <input type="text" class="form-control" name="whatsapp" id="inputAddress" placeholder="Enter whatsapp no here" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inputAddress">Mobile</label>
                                        <input type="text" class="form-control" name="mobile" id="inputAddress" placeholder="Enter mobile here" required>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="inputAddress">Email</label>
                                        <input type="text" class="form-control" name="email" id="inputAddress" placeholder="Enter Email here">
                                    </div>
                                    <div class="form-group col-md-7">
                                        <label for="inputAddress">Address</label>
                                        <input type="text" class="form-control" name="address" id="inputAddress" placeholder="Enter Address here">
                                    </div>
                                </div>
                                <button class="btn btn-outline-success" type="submit" name="upload">Next</button>
                                <a href="customer-details.php" class="btn btn-outline-danger">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>

<script src="assets/js/app.min.js"></script>
<script src="assets/bundles/cleave-js/dist/cleave.min.js"></script>
<script src="assets/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
<script src="assets/bundles/jquery-pwstrength/jquery.pwstrength.min.js"></script>
<script src="assets/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="assets/bundles/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
<script src="assets/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<script src="assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
<script src="assets/bundles/select2/dist/js/select2.full.min.js"></script>
<script src="assets/bundles/jquery-selectric/jquery.selectric.min.js"></script>
<script src="assets/js/page/forms-advanced-forms.js"></script>
<script src="assets/js/scripts.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
