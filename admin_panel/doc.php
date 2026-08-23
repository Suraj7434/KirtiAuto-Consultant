<?php
include 'config.php';
$sql = "SELECT DISTINCT t2.transaction_documents
        FROM transaction_details t1
        JOIN transaction_documents t2 ON t1.ID = t2.ID
        WHERE t2.ID = 3";

$stmt = $conn->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Display the results
print_r($results);
?>