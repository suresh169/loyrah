<?php
include 'db.php';
$res = $conn->query("SELECT * FROM site_settings");
echo "<h1>Site Settings Dump</h1>";
echo "<pre>";
while($row = $res->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

$target_dir = "uploads/settings/";
if(is_dir($target_dir)) {
    echo "<h2>Uploads Directory</h2>";
    print_r(scandir($target_dir));
} else {
    echo "<h2>Uploads Directory Missing</h2>";
}
?>
