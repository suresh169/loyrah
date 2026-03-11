<?php
include 'db.php';

$tables = ['products', 'contact_messages', 'admins'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "Table $table: EXISTS\n";
    } else {
        echo "Table $table: MISSING\n";
    }
}
?>
