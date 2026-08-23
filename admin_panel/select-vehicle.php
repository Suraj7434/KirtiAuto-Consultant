<?php
include('header.php');

$id = base64_decode($_GET['id']);
$query = "SELECT * FROM customer_vehicle where cust_id = '$id'";
$result = mysqli_query($conn, $query);


?> 

      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card"   style="background-color: transparent;">
                  <div class="card-header">
                    <h4>Customer Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th>
                              ID
                            </th>
                            <th>Vehicle No</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody   style="background-color: white;">
                        <?php
                          if (mysqli_num_rows($result) >   0) {

                           while($data = mysqli_fetch_assoc($result)) { 

                            ?>
                          <tr>
                            <td>
                            <?php echo $data['unique_id']; ?>
                            </td>
                            <td><?php echo $data['vehicle_no']; ?></td>
                            <td><?php echo $data['status']; ?></td>
                            
                            <td>
                              <?php
                              if($data['status'] == 'Quotation'){
                                ?>
                                Already Quotation Created
                                <?php
                              } else {
                                ?>
                                <a href="pro-create-quotation.php?id=<?php echo base64_encode($data['vehicle_no']); ?>" class="btn btn-success">Select</a>
                                <?php
                              }
                              ?>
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