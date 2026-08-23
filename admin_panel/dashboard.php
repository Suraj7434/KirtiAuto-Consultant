<?php

include ('header.php');

$today = date('Y-m-d');
$expiry_date_range = date('Y-m-d', strtotime('+10 day'));


?>
<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="row ">

      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Total Active Customer<br>By <?php echo $ledname; ?></h5>
                    <?php
                    $sql = "SELECT COUNT(*) AS leader from customer_registration where registrar_id = '$ledid' AND status = 'Active'";
                    $resultl = $conn->query($sql);
                    $rowl = $resultl->fetch_assoc();
                    ?>
                    <h2 class="mb-3 font-18 text-center"><?php echo $rowl['leader']; ?></h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="assets/img/banner/2.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Transactions by <?php echo $ledname; ?></h5>
                    <?php
                    $sql = "SELECT SUM(transaction_amount) AS vehicle from invoice_transaction WHERE transaction_type = 'transaction' AND registrar_id = '$ledid'";
                    $resultv = $conn->query($sql);
                    $rowv = $resultv->fetch_assoc();
                    $transt = $rowv['vehicle'];
                    ?>
                    <h2 class="mb-3 font-18 text-center"><?php echo $rowv['vehicle']; ?></h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="assets/img/banner/4.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Total Expenses By <?php echo $ledname; ?></h5>
                    <?php
                    $sql = "SELECT SUM(transaction_amount) AS total from invoice_transaction WHERE transaction_type = 'expenses' AND registrar_id = '$ledid'";
                    $resultll = $conn->query($sql);
                    $rowll = $resultll->fetch_assoc();
                    $expt = $rowll['total'];
                    ?>
                    <h2 class="mb-3 font-18 text-center"><?php echo $rowll['total']; ?></h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="assets/img/banner/1.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Total Profit <br>by <?php echo $ledname; ?></h5>
                    <?php
                    $sql = "SELECT SUM('$transt'-'$expt') AS total";
                    $resultll = $conn->query($sql);
                    $rowll = $resultll->fetch_assoc();
                    ?>
                    <h2 class="mb-3 font-18 text-center"><?php echo $rowll['total']; ?></h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="assets/img/banner/2.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row ">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Completed<br> Invoice by <?php echo $ledname; ?></h5>
                    <?php
                    $sql = "SELECT COUNT(*) AS vehicler from invoice where registrar_id = '$ledid' AND  status = 'Generated'";
                    $resultvr = $conn->query($sql);
                    $rowvr = $resultvr->fetch_assoc();
                    ?>
                    <h2 class="mb-3 font-18 text-center"><?php echo $rowvr['vehicler']; ?></h2>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                  <div class="banner-img">
                    <img src="assets/img/banner/3.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=insurance_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total Insurance Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS insurance_expired_count 
                                    FROM customer_vehicle 
                                    WHERE insurance_expiry_date < CURDATE() 
                                    AND insurance_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['insurance_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Insurance Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS insurance_expired_countt 
                                    FROM customer_vehicle 
                                    WHERE (insurance_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND insurance_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['insurance_expired_countt'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=vehicle_fitness_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total Fitness Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS fitness_expired_count 
                                    FROM customer_vehicle 
                                    WHERE vehicle_fitness_expiry_date < CURDATE() 
                                    AND vehicle_fitness_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['fitness_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Fitness Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS fitness_expiring_count 
                                    FROM customer_vehicle 
                                    WHERE (vehicle_fitness_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND vehicle_fitness_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['fitness_expiring_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=permit_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total Permit Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS permit_expired_count 
                                    FROM customer_vehicle 
                                    WHERE permit_expiry_date < CURDATE() 
                                    AND permit_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['permit_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Permit Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS permit_expiring_count 
                                    FROM customer_vehicle 
                                    WHERE (permit_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND permit_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['permit_expiring_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=road_tax_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total Road Tax Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS road_tax_expired_count 
                                    FROM customer_vehicle 
                                    WHERE road_tax_expiry_date < CURDATE() 
                                    AND road_tax_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['road_tax_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Road Tax Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS road_tax_expiring_count 
                                    FROM customer_vehicle 
                                    WHERE (road_tax_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND road_tax_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['road_tax_expiring_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=national_permit_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total National Permit Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS national_permit_expired_count 
                                    FROM customer_vehicle 
                                    WHERE national_permit_expiry_date < CURDATE() 
                                    AND national_permit_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['national_permit_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">National Permit Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS national_permit_expiring_count 
                                    FROM customer_vehicle 
                                    WHERE (national_permit_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND national_permit_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['national_permit_expiring_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=puc_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total PUC Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS puc_expired_count 
                                    FROM customer_vehicle 
                                    WHERE puc_expiry_date < CURDATE() 
                                    AND puc_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['puc_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">PUC Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS puc_expiring_count 
                                    FROM customer_vehicle 
                                    WHERE (puc_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND puc_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['puc_expiring_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
    <div class="card">
        <div class="card-statistic-4 text-center">
            <a href="show-expired-list.php?doc=environment_tax_expiry_date" class="btn btn-primary">
                <i class="fas fa-eye"></i> Click Here To View
            </a>
            <div class="align-items-center justify-content-between">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Total Environment Tax Expired</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS environment_tax_expired_count 
                                    FROM customer_vehicle 
                                    WHERE environment_tax_expiry_date < CURDATE() 
                                    AND environment_tax_expiry_date != 'N/A' 
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCount = $row['environment_tax_expired_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0 pt-3">
                        <div class="card-content text-center">
                            <h5 class="font-15">Environment Tax Going To Expire</h5>
                            <?php
                            $sql = "SELECT COUNT(*) AS environment_tax_expiring_count 
                                    FROM customer_vehicle 
                                    WHERE (environment_tax_expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    AND environment_tax_expiry_date != 'N/A'
                                    AND registrar_id = '$ledid'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalCountt = $row['environment_tax_expiring_count'];
                            ?>
                            <h2 class="mb-3 font-18 text-center"><?php echo $totalCountt; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

      
    </div>

  </section>

</div>
<?php
include ('footer.php');
?>
</div>
</div>
<!-- General JS Scripts -->
<script src="assets/js/app.min.js"></script>
<!-- JS Libraies -->
<!-- JS Libraies -->
<script src="assets/bundles/datatables/datatables.min.js"></script>
<script src="assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/bundles/jquery-ui/jquery-ui.min.js"></script>
<script src="assets/bundles/apexcharts/apexcharts.min.js"></script>
<!-- Page Specific JS File -->
<script src="assets/js/page/datatables.js"></script>
<script src="assets/js/page/index.js"></script>
<!-- Template JS File -->
<script src="assets/js/scripts.js"></script>
<!-- Custom JS File -->
<script src="assets/js/custom.js"></script>
<script>
  // Set the refresh interval in seconds
  var refreshInterval = 60; // 1 minute

  // Set the auto-refresh function
  function autoRefresh() {
    window.location.reload(true);
  }

  // Set the interval to refresh the page
  setInterval(autoRefresh, refreshInterval * 1000);
</script>
</body>


</html>