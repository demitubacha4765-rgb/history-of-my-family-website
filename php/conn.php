<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bacha_mijana_dh"; // Maqaan kun phpMyAdmin irratti jiraachuu qaba!

// Wal-qunnamtii uumuu
$conn = new mysqli($servername, $username, $password, $dbname);

// Wal-qunnamtii check gochuu
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
