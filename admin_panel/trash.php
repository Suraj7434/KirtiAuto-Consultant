<?php
include('header.php');
?>





<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">

          <div class="col-xl-12 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="card">
              <div class="card-header">
                <h3>Trash</h3>
              </div>
              <div class="card-statistic-4">
                <div class="align-items-center justify-content-between">
                  <div class="row ">
                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                      <div class="card-content text-center">
                        <button class="btn btn-success " onclick="window.location.href='quotation-trash.php'"
                          style="margin-right: 100px; padding-bottom:50px; height: 50px;"><i class="fas fa-trash"></i> <br>Quotation Trash</button>
                        <button class="btn btn-danger " onclick="window.location.href='invoice-trash.php'"
                          style="margin-right: 100px;padding-bottom:50px;height: 50px;"><i class="fas fa-trash"></i> <br>Invoice Trash</button>
                        <button class="btn btn-primary " onclick="window.location.href='customer-trash.php'"
                          style="margin-right: 100px;padding-bottom:50px;height: 50px;"><i class="fas fa-trash"></i> <br>Customer Trash</button>
                      </div>
                    </div>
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