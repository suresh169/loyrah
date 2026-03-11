<?php
include 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS chat_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    sender ENUM('user', 'admin') NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table chat_messages created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

// Add index just in case
$conn->query("CREATE INDEX idx_user_id ON chat_messages(user_id)");

echo "<br>Done.";
?>
