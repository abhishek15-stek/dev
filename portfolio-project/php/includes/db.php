<?php
// This file handles database connections for the PHP backend.

$host = 'your_host'; // e.g., 'localhost' or your cloud database host
$dbname = 'your_database_name'; // your database name
$username = 'your_username'; // your database username
$password = 'your_password'; // your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>