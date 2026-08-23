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

error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {


  $today =  $_POST['datefrom'];
  $expiry_date_range =  $_POST['dateto'];



	$sql = "SELECT `ID`, `vehicle_no`, `driving_license_no`, `client_name`, `whatsapp_no`, `mobile_no`, `email_id`,
        `DL_expiry_date`,`vehicle_fitness_expiry_date`,`insurance_expiry_date`,`permit_expiry_date`,`authorization_expiry_date`,
        `road_tax_expiry_date`,`environment_tax_expiry_date`,`puc_expiry_date`,
        CASE
          WHEN `DL_expiry_date` < '$today' THEN 'Expired'
          WHEN `DL_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `DL_status`,
        CASE
          WHEN `vehicle_fitness_expiry_date` < '$today' THEN 'Expired'
          WHEN `vehicle_fitness_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Vehicle_Fitness_status`,
        CASE
          WHEN `insurance_expiry_date` < '$today' THEN 'Expired'
          WHEN `insurance_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Insurance_status`,
        CASE
          WHEN `permit_expiry_date` < '$today' THEN 'Expired'
          WHEN `permit_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Permit_status`,
        CASE
          WHEN `authorization_expiry_date` < '$today' THEN 'Expired'
          WHEN `authorization_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Authorization_status`,
        CASE
          WHEN `road_tax_expiry_date` < '$today' THEN 'Expired'
          WHEN `road_tax_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Road_Tax_status`,
        CASE
          WHEN `environment_tax_expiry_date` < '$today' THEN 'Expired'
          WHEN `environment_tax_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Environment_Tax_status`,
        CASE
          WHEN `puc_expiry_date` < '$today' THEN 'Expired'
          WHEN `puc_expiry_date` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `PUC_status`
        FROM `customer_registration`
        WHERE `registrar` = '$ledname'";

$result = mysqli_query($conn, $sql);


	
}

?> 
<?php
include('header.php');
?>
      <!-- Main Content -->
      <div class="main-content">
          <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Search Expiry Details</h4>
                  </div>
                  <div class="card-body">
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Date From</label>
                      <input type="date" class="form-control" name="datefrom" id="inputAddress" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="inputAddress">Date To</label>
                      <input type="date" class="form-control" name="dateto" id="inputAddress" required>
                    </div>
                    </div>
                    <button class="btn btn-primary " type="submit" name="upload">Search</button> 
                    <a href="index.php " class="btn btn-outline-danger">Cancel</a>
                 
                </form>
                  </div>
                 
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="section">
            <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Expiring document of customer</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Vehicle No</th>
                            <th>DL Expiry Status</th>
                            <th>Vehicle Fitness Status</th>
                            <th>Insurance Status</th>
                            <th>Permit Status</th>
                            <th>Authorization Status</th>
                            <th>Road Tax Status</th>
                            <th>Environment Tax Status</th>
                            <th>PUC Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 
                                $document1_status = $data['DL_status'];
                                $document2_status = $data['Vehicle_Fitness_status'];
                                $document3_status = $data['Insurance_status'];
                                $document4_status = $data['Permit_status'];
                                $document5_status = $data['Authorization_status'];
                                $document6_status = $data['Road_Tax_status'];
                                $document7_status = $data['Environment_Tax_status'];
                                $document8_status = $data['PUC_status'];
                                
                                // set the default color
                                $document1_color = "green";
                                $document2_color = "green";
                                $document3_color = "green";
                                $document4_color = "green";
                                $document5_color = "green";
                                $document6_color = "green";
                                $document7_color = "green";
                                $document8_color = "green";
                                
                                
                                // check the status and update color for document 1
                                if ($document1_status == "Expired") {
                                    $document1_color = "red";
                                } elseif ($document1_status == "Going to expire") {
                                    $document1_color = "blue";
                                }
                                
                                // check the status and update color for document 2
                                if ($document2_status == "Expired") {
                                    $document2_color = "red";
                                } elseif ($document2_status == "Going to expire") {
                                    $document2_color = "blue";
                                }
                                
                                // check the status and update color for document 3
                                if ($document3_status == "Expired") {
                                    $document3_color = "red";
                                } elseif ($document3_status == "Going to expire") {
                                    $document3_color = "blue";
                                }
                                
                                // check the status and update color for document 4
                                if ($document4_status == "Expired") {
                                    $document4_color = "red";
                                } elseif ($document4_status == "Going to expire") {
                                    $document4_color = "blue";
                                }
                                
                                // check the status and update color for document 5
                                if ($document5_status == "Expired") {
                                    $document5_color = "red";
                                } elseif ($document5_status == "Going to expire") {
                                    $document5_color = "blue";
                                }
                                
                                // check the status and update color for document 6
                                if ($document6_status == "Expired") {
                                    $document6_color = "red";
                                } elseif ($document6_status == "Going to expire") {
                                    $document6_color = "blue";
                                }
                                
                                // check the status and update color for document 7
                                if ($document7_status == "Expired") {
                                    $document7_color = "red";
                                } elseif ($document7_status == "Going to expire") {
                                    $document7_color = "blue";
                                }
                                
                                // check the status and update color for document 8
                                if ($document8_status == "Expired") {
                                    $document8_color = "red";
                                } elseif ($document8_status == "Going to expire") {
                                    $document8_color = "blue";
                                }
                                
                                
                                ?>
                                <tr>
                                    <td><?php echo $data['client_name']; ?></td>
                                    <td><?php echo $data['vehicle_no']; ?></td>
                                    <td style="color: <?php echo $document1_color; ?>"><?php echo $document1_status; ?><br>(<?php echo $data['DL_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document2_color; ?>"><?php echo $document2_status; ?><br>(<?php echo $data['vehicle_fitness_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document3_color; ?>"><?php echo $document3_status; ?><br>(<?php echo $data['insurance_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document4_color; ?>"><?php echo $document4_status; ?><br>(<?php echo $data['permit_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document5_color; ?>"><?php echo $document5_status; ?><br>(<?php echo $data['authorization_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document6_color; ?>"><?php echo $document6_status; ?><br>(<?php echo $data['road_tax_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document7_color; ?>"><?php echo $document7_status; ?><br>(<?php echo $data['environment_tax_expiry_date'];?>)</td>
                                    <td style="color: <?php echo $document8_color; ?>"><?php echo $document8_status; ?><br>(<?php echo $data['puc_expiry_date'];?>)</td>
                                    
                            <td>
                                <a href="update-user.php?id=<?php echo $data['vehicle_no']; ?>" class="btn btn-success "><i data-feather="edit"></i></a>
                                <a href="https://wa.me/<?php echo $data['whatsapp']; ?>?text=Your Quotation No is <?php echo $data['quotation_no']; ?> Visit To download your quotation https://radhakrishnawebsolution.com/RTO/pdf.php?id=<?php echo $data['quotation_no']; ?>" target="_blank" class="btn btn-info"><i data-feather="send"></i></a>
                            </td>
                          </tr>
                          <?php
                              }} else { ?>
                                <tr>
                                <td colspan="8">No data found</td>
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