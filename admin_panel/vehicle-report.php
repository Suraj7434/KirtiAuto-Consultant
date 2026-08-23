<?php


include('header.php');

$query = "SELECT * FROM customer_vehicle where registrar_id = '$ledid'";
$result = mysqli_query($conn, $query);


?>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Export Vehicle Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Compnay Name</th>
                                            <th>Vehicle No</th>
                                            <th>Mobile</th>
                                            <th>Expire Documents</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($result) > 0) {

                                            while ($data = mysqli_fetch_assoc($result)) {
                                                $cid = $data['cust_id'];
                                                $sql = "SELECT * FROM `customer_registration` WHERE cust_id = '$cid'";
                                                $resultv = $conn->query($sql);
                                                while ($rowv = $resultv->fetch_assoc()) {

                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?php echo $data['cust_id']; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $rowv['company_name']; ?>
                                                        </td>
                                                        <?php
                                                        $cid = $data['cust_id'];
                                                        $sql = "SELECT * FROM `customer_registration` WHERE cust_id = '$cid'";
                                                        $resultv = $conn->query($sql);
                                                        $rowv = $resultv->fetch_assoc();
                                                        ?>
                                                        <td>
                                                            <?php echo $data['vehicle_no']; ?>
                                                        </td>

                                                        <td>
                                                            <div>
                                                                <?php echo $rowv['mobile']; ?>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $documents = [
                                                                'Vehicle Fitness' => 'vehicle_fitness_expiry_date',
                                                                'Insurance' => 'insurance_expiry_date',
                                                                'Permit' => 'permit_expiry_date',
                                                                'Professional Tax' => 'professional_tax',
                                                                'Road Tax' => 'road_tax_expiry_date',
                                                                'National Permit' => 'national_permit_expiry_date',
                                                                'PUC' => 'puc_expiry_date'
                                                            ];

                                                            // Initialize an empty string to store expired document names
                                                            $expiredDocuments = '';

                                                            // Iterate through each document
                                                            foreach ($documents as $docName => $columnName) {
                                                                // SQL query to check if the document has expired for a specific registrar
                                                                $sqld = "SELECT * FROM customer_vehicle WHERE registrar_id = '$ledid' AND $columnName < CURDATE()";

                                                                // Execute the query
                                                                $resultdd = $conn->query($sqld);

                                                                // Check if there are any expired documents
                                                                if ($resultdd->num_rows > 0) {
                                                                    // Concatenate the document name to the string
                                                                    $expiredDocuments .= "$docName, ";
                                                                }
                                                            }

                                                            // Trim the trailing comma and space
                                                            $expiredDocuments = rtrim($expiredDocuments, ', ');

                                                            // Display the string of expired documents
                                                            echo $expiredDocuments;
                                                            ?>
                                                        </td>


                                                    </tr>
                                                    <?php
                                                }
                                            }
                                        } else { ?>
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