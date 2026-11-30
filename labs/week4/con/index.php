<?php
try {
    // XAMPP version - adapted from slide (uni version used mysql.cms.gre.ac.uk / mdb_pm76 / pm76)
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mrnam;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $output = "Database Connection Established";
} catch (PDOException $e) {
    $output = "Unable to connect to the database server: " . $e->getMessage(); // dev version 2
    // $output = "Unable to connect to the database server: "; // public version
}
include 'templates/output.html.php';
