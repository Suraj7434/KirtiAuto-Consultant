<?php
// Establish database connection
include('config.php');

// Define the date range
$today = date('Y-m-d');
$expiry_date_range = date('Y-m-d', strtotime('+10 day'));
echo $today;
echo $expiry_date_range;


$sql = "SELECT `ID`, `vehicle_no`, `driving_license_no`, `client_name`, `whatsapp_no`, `mobile_no`, `email_id`,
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
          WHEN `professional_tax` < '$today' THEN 'Expired'
          WHEN `professional_tax` <= '$expiry_date_range' THEN 'Going to expire'
          ELSE 'Valid'
        END AS `Professional_Tax_status`,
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
        WHERE `registrar` = 'Jagdish Reddy'";

$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {
    echo "<table><tr><th>ID</th><th>Vehicle No</th><th>Client Name</th><th>DL Expiry Status</th><th>Vehicle Fitness Status</th><th>Insurance Status</th><th>Permit Status</th><th>Authorization Status</th><th>Professional Tax Status</th><th>Road Tax Status</th><th>Environment Tax Status</th><th>PUC Status</th></tr>";
    

      while($row = mysqli_fetch_assoc($result)) {
         echo "<tr><td>" . $row["ID"]. "</td><td>" . $row["vehicle_no"]. "</td><td>" . $row["client_name"]. "</td><td>" . $row["DL_status"]. "</td><td>" . $row["Vehicle_Fitness_status"]. "</td><td>" . $row["Insurance_status"]. "</td><td>" . $row["Permit_status"]. "</td><td>" . $row["Authorization_status"]. "</td><td>" . $row["Professional_Tax_status"]. "</td><td>" . $row["Road_Tax_status"]. "</td><td>" . $row["Environment_Tax_status"]. "</td><td>" . $row["PUC_status"]. "</td></tr>";

      }
      echo "</table>";
} else {

   echo "No records found";
   
   }

mysqli_close($conn);

?>

