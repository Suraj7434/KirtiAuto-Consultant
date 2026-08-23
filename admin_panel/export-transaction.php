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
$query = "SELECT * FROM transaction_details where users = '$ledname'";
$result = mysqli_query($conn, $query);


?> 
<?php
include('header.php');
?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Export Leader Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Transaction Name</th>
                            <th>Transaction Amount</th>
                            <th>No. of Documents</th>
                            <th>User</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 
                            $id1 = $data['ID'];
                            ?>
                          <tr>
                            <td>
                            <?php echo $data['ID']; ?>
                            </td>
                            <td><?php echo $data['transaction_name']; ?></td>
                            <td><?php echo $data['transaction_amount']; ?></td>
                            <td>
                            
                             <?php 

                          $sql = mysqli_query($conn, "SELECT COUNT(*) AS user from transaction_documents where ID = '$id1'");

                        while ($datac = $sql->fetch_assoc()){
                            ?>
                              <div><?php echo $datac['user']; ?></div>
                              <?php
                           } ?>
                            </td>
                            <td>
                              <div><?php echo $data['users']; ?></div>
                            </td>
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
  <!-- Page Specific JS File -->
  <script src="assets/bundles/datatables/datatables.min.js"></script>
  <script src="assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
  <script src="assets/bundles/datatables/export-tables/dataTables.buttons.min.js"></script>
  <script src="assets/bundles/datatables/export-tables/buttons.flash.min.js"></script>
  <script src="assets/bundles/datatables/export-tables/jszip.min.js"></script>
  <script src="assets/bundles/datatables/export-tables/pdfmake.min.js"></script>
  <script src="assets/bundles/datatables/export-tables/vfs_fonts.js"></script>
  <script src="assets/bundles/datatables/export-tables/buttons.print.min.js"></script>
  <script src="assets/js/page/datatables.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- export-table.html  21 Nov 2019 03:56:01 GMT -->
</html>