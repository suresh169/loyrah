<?php
$servername = "localhost";
$username = "u417172909_laryoh";
$password = "Laryoh@111914";
$dbname = "u417172909_laryoh";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
