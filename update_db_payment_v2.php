<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'db.php';

echo "<h2>Starting Database Upgrade...</h2>";

// 1. Create site_settings table if not exists (or update)
$check = $conn->query("SHOW TABLES LIKE 'site_settings'");
if($check->num_rows == 0) {
    $sql = "CREATE TABLE site_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) UNIQUE,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if ($conn->query($sql)) echo "<p style='color:green'>Created table 'site_settings'.</p>";
    else echo "<p style='color:red'>Error creating 'site_settings': " . $conn->error . "</p>";
}

// Check columns in site_settings (we might want a different structure or just keys)
// Actually, KEY-VALUE pair is better for settings. 
// But the user might want a specific 'settings' row. 
// Let's stick to a KEY-VALUE structure for flexibility. 
// Insert default keys if missing.

$defaults = [
    'upi_qr_image' => '',
    'bank_details' => "Bank Name: Example Bank\nAcc No: 1234567890\nIFSC: EXMP0001234"
];

foreach ($defaults as $key => $val) {
    $check_key = $conn->query("SELECT * FROM site_settings WHERE setting_key = '$key'");
    if($check_key->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->bind_param("ss", $key, $val);
        $stmt->execute();
        echo "<p style='color:green'>Inserted default setting: $key</p>";
    }
}

// 2. Update ORDERS table
$cols = [
    'payment_screenshot' => "VARCHAR(255) NULL",
    'transaction_id' => "VARCHAR(255) NULL"
];

foreach ($cols as $col => $def) {
    $check_col = $conn->query("SHOW COLUMNS FROM orders LIKE '$col'");
    if($check_col->num_rows == 0) {
        $sql = "ALTER TABLE orders ADD COLUMN $col $def";
        if ($conn->query($sql)) echo "<p style='color:green'>Added column '$col' to orders.</p>";
        else echo "<p style='color:red'>Error adding '$col': " . $conn->error . "</p>";
    } else {
        echo "<p style='color:orange'>Column '$col' already exists.</p>";
    }
}

echo "<h3>Upgrade Complete.</h3>";
?>
