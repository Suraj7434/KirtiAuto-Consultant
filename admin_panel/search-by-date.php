<?php
include('header.php');
$query = "SELECT * FROM quotation WHERE registrar_id='$ledid'";
$result = mysqli_query($conn, $query);
error_reporting(0);

$msg = "";

// If upload button is clicked ...
if (isset($_POST['upload'])) {


  $datefrom =  $_POST['datefrom'];
  $dateto =  $_POST['dateto'];



	// Get all the submitted data from the form
	$query = "SELECT * FROM quotation WHERE created_at >= '$datefrom' AND created_at <= '$dateto' AND registrar_id='$ledid'";


	// Execute query
    $result = mysqli_query($conn, $query);
	
}

?> 
      <!-- Main Content -->
      <div class="main-content">
          <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Search Report</h4>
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
                    <a href="quotation.php " class="btn btn-outline-danger">Cancel</a>
                 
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
                    <h4>Export Quotation Details</h4>
                  </div>
                  <div class="card-body">
                      <button class="btn btn-success" onclick="exportTableToCSV('RTO')">CSV</button>
                    <div class="table-responsive">
                      <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                        <thead>
                          <tr>
                            <th>Quotation No</th>
                            <th>Client Name</th>
                            <th>Vehicle No</th>
                            <th>Transaction Amount</th>
                            <th>Expenses Amount</th>
                            <th>Profit</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 
                            $id1 = $data['ID'];
                            $id = $data['quotation_no'];
                            ?>
                          <tr>
                            <td>
                            <?php echo $id ?>
                            </td>
                              <?php
                              $sql1 = mysqli_query($conn, "SELECT * from customer_registration where cust_id = '$data[cust_id]' AND registrar_id = '$ledid'");
                              while ($dataled1 = $sql1->fetch_assoc()){
                              ?>
                            <td><?php echo $dataled1['customer_name']; ?></td>
                            <?php } ?>

                            <td><?php echo $data['vehicle_no']; ?></td>
                            <?php
                             $sql = "SELECT SUM(transaction_amount) AS vehicle from quotation_transaction WHERE quotation_no ='$id' AND transaction_type ='transaction' AND registrar_id = '$ledid'";
                             $resultv = $conn->query($sql);
                               $rowv =  $resultv->fetch_assoc();
                               $transt = $rowv['vehicle'];
                             ?>
                            <td><?php echo $rowv['vehicle']; ?></td>
                            <?php
                             $sql = "SELECT SUM(transaction_amount) AS vehicle from quotation_transaction WHERE quotation_no ='$id' AND transaction_type ='expenses' AND registrar_id = '$ledid'";
                             $resulte = $conn->query($sql);
                               $rowe =  $resulte->fetch_assoc();
                               $expt = $rowe['vehicle'];
                             ?>
                            <td><?php echo $rowe['vehicle']; ?></td>
                            <?php
                            $profit = $transt - $expt;
                            $totalProfit += $profit;
                            ?>
                             <td><?php echo $profit; ?></td>
                            <td>
                              <div><?php echo $data['status']; ?></div>
                            </td>
                          </tr>
                          <?php
                              }} else { ?>
                                <tr>
                                <td colspan="6">No data found</td>
                                </tr>
                            <?php } ?>
                            <tr></tr>
                            <tr>
                    <td colspan="5" align="right"><b>Total Profit:</b></td>
                    <td><b><?php echo $totalProfit; ?></b></td>
                    <td></td>
                </tr>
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
   <script>
    function exportTableToCSV(filename) {
        var csv = [];
        var rows = document.querySelectorAll("table tr");

        for (var i = 0; i < rows.length; i++) {
            var row = [],
                cols = rows[i].querySelectorAll("td, th");

            for (var j = 0; j < cols.length; j++)
                row.push(cols[j].innerText);

            csv.push(row.join(","));
        }

        downloadCSV(csv.join("\n"), filename);
    }

    function downloadCSV(csv, filename) {
        var csvFile;
        var downloadLink;

        csvFile = new Blob([csv], {
            type: "text/csv"
        });
        downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();

    }
</script>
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