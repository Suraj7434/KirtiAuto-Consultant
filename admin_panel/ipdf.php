<?php

include('config.php');

$id = base64_decode($_GET['id']);
$sql = mysqli_query($conn, "SELECT * From  invoice where invoice_no = '$id'");

while ($datavc = $sql->fetch_assoc()) {

    $vc = $datavc['vehicle_no'];
    $cid = $datavc['cust_id'];
}
$sql = mysqli_query($conn, "SELECT * FROM customer_registration where cust_id = '$cid'");
while ($datacust = $sql->fetch_assoc()) {
    $com = $datacust['customer_name'];
    $custname = $datacust['company_name'];
    $custmobile = $datacust['mobile'];
    $custemail = $datacust['email_id'];
    $custstatus = $datacust['status'];
    $ledname = $datacust['registrar_id'];
}
$sql = mysqli_query($conn, "SELECT * From  users where register_id ='$ledname'");

while ($dataled = $sql->fetch_assoc()) {

    $ledname = $dataled['name'];
    $ledmobile = $dataled['mobile'];
    $ledaddress = $dataled['address'];
}

$sql = mysqli_query($conn, "SELECT * From  invoice where invoice_no ='$id'");

while ($dataqut = $sql->fetch_assoc()) {

    $qid = $dataqut['ID'];
    $status = $dataqut['payment_status'];
    $date = $dataqut['created_at'];
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoice #
        <?php echo $id; ?>
    </title>
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">

    <style type="text/css">
        body {
            margin-top: 10px;
            background: #eee;
        }
    </style>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="pdf.css" />
    <script src="pdf.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

</head>

<body>
    <div class="container d-flex justify-content-center mt-50 mb-50">
        <div class="row">
            <div class="col-md-12 text-right mb-3">
                <button class="btn btn-danger" id="download">Download</button>
            </div>
            <div class="col-md-12">
                <div class="card" id="invoice">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-lg-12">
                                <h3 class="text-center">Invoice</h3>
                                <div class="invoice-from">
                                    <ul class="list-unstyled text-right"><br>
                                        <li><strong>Invoice From</strong></li>
                                        <li>
                                            <?php echo $ledname; ?>
                                        </li>
                                        <li>
                                            <?php echo $ledmobile; ?>
                                        </li>
                                        <li>
                                            <?php echo $ledaddress; ?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="invoice-details mt25">
                                    <div class="well">
                                        <ul class="list-unstyled text-left mb0">
                                            <li><strong>Invoice To</strong></li>
                                            <li><strong>Invoice No:</strong>
                                                <?php echo $id; ?>
                                            </li>
                                            <li><strong>Invoice Date:</strong>
                                                <?php echo $date; ?>
                                            </li>
                                            <li><strong>Company Name:</strong>
                                                <?php echo $custname; ?>
                                            </li>
                                            <li><strong>Customer Name:</strong>
                                                <?php echo $com; ?>
                                            </li>
                                            <li><strong>Mobile:</strong>
                                                <?php echo $custmobile; ?>
                                            </li>
                                            <li><strong>Email ID:</strong>
                                                <?php echo $custemail; ?>
                                            </li>
                                            <li><strong>Vehicle No:</strong>
                                                <?php echo $vc; ?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>


                                <div class="invoice-items">
                                    <div class="table-responsive" style="overflow: hidden; " tabindex="0">
                                        <style type="text/css">
                                            body {
                                                counter-reset: Serial;
                                            }

                                            table {
                                                border-collapse: separate;
                                            }

                                            tr td:first-child:before {
                                                counter-increment: Serial;
                                                content: counter(Serial);
                                            }
                                        </style>
                                        <table style="border-top: 1;" class="table table-bordered" border="2"
                                            cellpadding="10">
                                            <thead>
                                                <tr>
                                                    <th class="per25 text-center ">#</th>
                                                    <th class="per70 text-center">Description</th>
                                                    <th class="per25 text-center">Total</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <?php
                                                $sql = mysqli_query($conn, "SELECT * FROM invoice_transaction where invoice_no ='$id' AND transaction_type ='transaction'");
                                                while ($dataquo = $sql->fetch_assoc()) {
                                                    ?>
                                                    <tr>

                                                        <td></td>
                                                        <td>
                                                            <?php echo $dataquo['transaction_name']; ?>
                                                        </td>
                                                        <td class="text-center">₹
                                                            <?php echo $dataquo['transaction_amount']; ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>


                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="2" class="text-right">Total:</th>
                                                    <?php
                                                    $sql = "SELECT SUM(transaction_amount) AS vehicle from invoice_transaction WHERE invoice_no ='$id' AND transaction_type ='transaction'";
                                                    $resultv = $conn->query($sql);
                                                    $rowv = $resultv->fetch_assoc();
                                                    ?>
                                                    <th class="text-center">₹
                                                        <?php echo $rowv['vehicle']; ?>
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                    </div>
                                    <div class="card-footer"> <span class="text-muted"> For Any Enquiry Contact +91
                                            <?php echo $ledmobile; ?>
                                        </span> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
                    <script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
                    <script type="text/javascript">

                    </script>
</body>

</html>