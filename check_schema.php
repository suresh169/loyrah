<?php
include 'db.php';

$result = $conn->query("DESCRIBE orders");
if ($result) {
    echo "Columns in 'orders' table:\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error describing table: " . $conn->error;
}
?>