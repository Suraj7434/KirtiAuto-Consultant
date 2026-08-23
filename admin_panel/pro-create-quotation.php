<?php
session_start();
if (!isset($_SESSION['loggeduser'])) {
    header("Location:login.php");
    exit();
}
include('config.php');

$lead = $_SESSION['register_id'];
$sql = mysqli_query($conn, "SELECT * FROM users WHERE register_id = '$lead'");

while ($dataled = $sql->fetch_assoc()) {
    $ledid = $dataled['register_id'];
    $ledname = $dataled['name'];
    $ledmobile = $dataled['mobile'];
    $qno = $dataled['quotation_no'];
}

// Function to generate quotation number
$id = base64_decode($_GET['id']);
$sql1 = mysqli_query($conn, "SELECT * FROM customer_vehicle WHERE vehicle_no = '$id'");
$data1 = mysqli_fetch_assoc($sql1);
$cust_id = $data1['cust_id'];
$unique_id = $data1['unique_id'];

$sql = mysqli_query($conn, "SELECT * FROM quotation WHERE vehicle_no = '$id' AND status='Pending'");
$data = mysqli_fetch_assoc($sql);

if ($data > 0) {
    echo "<script>alert('Quotation Already Created');window.location.href='select-vehicle.php?id=" . base64_encode($cust_id) . "';</script>"; 
} else {
    
function generateQuotationNumber()
{
    global $ledid;
    // You can customize the prefix, separator, and starting number as needed
    $prefix = 'QUO';  // Quotation number prefix
    $separator = '-'; // Separator between prefix and number

    // Connect to MySQL database
    include('config.php');

    // Fetch the current starting number from the database
    $query = "SELECT quotation_no FROM users WHERE register_id = '$ledid'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $startNumber = $row['quotation_no'];

    // Get the current year
    $year = date('Y');

    // Generate the quotation number by combining prefix, separator, year, and the incremented number
    $quotationNumber = $prefix . $separator . $year . $separator . $ledid . $separator .$startNumber;

    // Update the starting number for the next quotation number
    $startNumber++;
    $query = "UPDATE users SET quotation_no = ? WHERE register_id = '$ledid'"; // Update the start_number where id is 1
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $startNumber); // 'i' indicates an integer parameter
    $stmt->execute();

    // Check for database update errors
    if ($stmt->error) {
        die('Error updating quotation number: ' . $stmt->error);
    }

    // Close database connection
    $stmt->close();
    $conn->close();

    return $quotationNumber;
}

// Connect to MySQL database
include('config.php');

// Generate quotation number
$quotationNumber = generateQuotationNumber();

// Insert quotation number into database
$query = "INSERT INTO quotation (quotation_no, vehicle_no, registrar_id, status, cust_id, unique_id) VALUES (?, ?, '$ledid', 'Pending' , '$cust_id', '$unique_id')";
$stmt = $conn->prepare($query);
$stmt->bind_param('ss', $quotationNumber, $vehicleNo); // 'ss' indicates two string parameters
$vehicleNo = "$id"; // Set the vehicle number
$stmt->execute();

// Check for database insertion errors
if ($stmt->error) {
    die('Error inserting quotation number: ' . $stmt->error);
} else {
    // Retrieve the last inserted ID from the database
    $quotationId = $stmt->insert_id;

    // Generate link with quotation number and vehicle number as query parameters
    $link = 'create-quatation.php?id=' . urlencode(base64_encode($quotationNumber));
   
     echo "<script type='text/javascript'> document.location = '$link'; </script>";
}

// Close database connection
$stmt->close();
$conn->close();
}
?>
