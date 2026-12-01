<?php
try {
    $connection = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mrnam;charset=utf8mb4', 'root', '');
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $output = "Database Connection Established";
} catch (PDOException $e) {
    $output = "Unable to connect to the database server: " . $e->getMessage();
}
include 'templates/output.html.php';
