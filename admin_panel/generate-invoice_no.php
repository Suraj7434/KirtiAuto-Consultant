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
    $ino = $dataled['invoice_no'];
}

// Function to generate invoice number
$id = base64_decode($_GET['id']);
$sql1 = mysqli_query($conn, "SELECT * FROM quotation WHERE quotation_no = '$id'");
$data1 = mysqli_fetch_assoc($sql1);
$vehicleNo = $data1['vehicle_no'];
$cust_id = $data1['cust_id'];
$unique_id = $data1['unique_id'];

$sql = mysqli_query($conn, "SELECT * FROM invoice WHERE vehicle_no = '$vehicleNo' AND status='Pending'");
$data = mysqli_fetch_assoc($sql);

if ($data > 0) {
    echo "<script>alert('Invoice Already Created');window.location.href='select-vehicle.php?id=" . base64_encode($cust_id) . "';</script>";
} else {

    function generateInvoiceNumber()
    {
        global $ledid, $conn;
        // You can customize the prefix, separator, and starting number as needed
        $prefix = 'INV';  // Invoice number prefix
        $separator = '-'; // Separator between prefix and number

        // Fetch the current starting number from the database
        $query = "SELECT invoice_no FROM users WHERE register_id = '$ledid'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
        $startNumber = $row['invoice_no'];

        // Get the current year
        $year = date('Y');

        // Generate the invoice number by combining prefix, separator, year, and the incremented number
        $invoiceNumber = $prefix . $separator . $year . $separator . $ledid . $separator . $startNumber;

        // Update the starting number for the next invoice number
        $startNumber++;
        $query = "UPDATE users SET invoice_no = ? WHERE register_id = '$ledid'"; // Update the start_number where id is 1
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $startNumber); // 'i' indicates an integer parameter
        $stmt->execute();

        // Check for database update errors
        if ($stmt->error) {
            die('Error updating invoice number: ' . $stmt->error);
        }

        // Close database connection
        $stmt->close();

        return $invoiceNumber;
    }

    // Generate invoice number
    $invoiceNumber = generateInvoiceNumber();

    // Insert invoice number into the database
    $query = "INSERT INTO invoice (invoice_no, vehicle_no, registrar_id, status, cust_id, unique_id) VALUES (?, ?, '$ledid', 'Generated', '$cust_id', '$unique_id')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $invoiceNumber, $vehicleNo); // 'ss' indicates two string parameters
    $stmt->execute();

    $sql = mysqli_query($conn, "SELECT D_id, registrar_id FROM quotation_documents WHERE quotation_no = '$id'");
    while ($data = mysqli_fetch_assoc($sql)) {
        $doc = $data['D_id'];
        $reg = $data['registrar_id'];
        $sql1 = mysqli_query($conn, "INSERT INTO invoice_document (invoice_no, document, registrar_id) VALUES ('$invoiceNumber', '$doc', '$reg')");
    }

    $sql = mysqli_query($conn, "SELECT * FROM quotation_transaction WHERE quotation_no = '$id'");
    while ($data = mysqli_fetch_assoc($sql)) {
        $tname = $data['transaction_name'];
        $tamount = $data['transaction_amount'];
        $ttype = $data['transaction_type'];
        $reg = $data['registrar_id'];
        $sql1 = mysqli_query($conn, "INSERT INTO invoice_transaction (invoice_no, transaction_name, transaction_amount, transaction_type, registrar_id) VALUES ('$invoiceNumber', '$tname', '$tamount', '$ttype', '$reg')");
    }
    
    $sql = mysqli_query($conn, "DELETE FROM quotation WHERE quotation_no = '$id'");
    $sql = mysqli_query($conn, "DELETE FROM quotation_documents WHERE quotation_no = '$id'");
    $sql = mysqli_query($conn, "DELETE FROM quotation_transaction WHERE quotation_no = '$id'");
    $sql = mysqli_query($conn, "UPDATE customer_vehicle SET status = 'Active' WHERE vehicle_no = '$vehicleNo'");

    // Check for database insertion errors
    if ($stmt->error) {
        die('Error inserting invoice number: ' . $stmt->error);
    } else {
        // Retrieve the last inserted ID from the database
        $invoiceId = $stmt->insert_id;

        // Generate a link with invoice number and vehicle number as query parameters
        $link = 'invoice.php';

        echo "<script type='text/javascript'> document.location = '$link'; </script>";
    }

    // Close database connection
    $stmt->close();
    $conn->close();
}
?>
