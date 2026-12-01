<?php
try {
    $connection = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mrnam;charset=utf8mb4', 'root', '');
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = 'SELECT joketext, jokedate, image FROM joke_pic';
    $jokes = $connection->query($sql);
} catch (PDOException $e) {
    $error = 'Unable to connect to the database server: ' . $e->getMessage();
}
include 'templates/jokes.html.php';
