ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'db.php';

// SQL to add google_id column
$sql = "ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL DEFAULT NULL AFTER email";

if ($conn->query($sql) === TRUE) {
    echo "Success: Column 'google_id' added to 'users' table.";
} else {
    // Check if duplicate column error
    if($conn->errno == 1060) {
        echo "Info: Column 'google_id' already exists.";
    } else {
        echo "Error updating database: " . $conn->error;
    }
}

// Optional: Add index for performance
$conn->query("ALTER TABLE users ADD INDEX (google_id)");

echo "<br>Database update script completed.";
?>
