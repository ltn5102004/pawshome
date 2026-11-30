<?php
// Week 4 task 2 - output the jokes from the joke table
// Source: COMP1841 Week 4 lecture "PHP and MySQL", slides 35-39 (Prichard, 2026)
try {
    // XAMPP version - uni version: mysql:host=mysql.cms.gre.ac.uk; dbname=mdb_xxxx
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mrnam;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = 'SELECT joketext FROM joke';
    $jokes = $pdo->query($sql);
} catch (PDOException $e) {
    $error = 'Unable to connect to the database server: ' . $e->getMessage(); // dev version 2
    // $error = 'Unable to connect to the database server.'; // public version
}
include 'templates/jokes.html.php';
