<?php
include 'db.php';

// Add attachment_url column if it doesn't exist
$check = $conn->query("SHOW COLUMNS FROM chat_messages LIKE 'attachment_url'");
if ($check->num_rows == 0) {
    if ($conn->query("ALTER TABLE chat_messages ADD COLUMN attachment_url TEXT DEFAULT NULL AFTER message")) {
        echo "Column attachment_url added successfully.";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "Column attachment_url already exists.";
}
?>
