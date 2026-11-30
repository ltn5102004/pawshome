<?php
// Week 4 task 3 - jokes with a formatted date and an image, in an HTML table
// Source: COMP1841 Week 4 lecture "Displaying Images", slides 4-11 (Prichard, 2026)
// The images are kept in the images/ folder and only the file name is stored in the joke_pic table (slide 8).
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mrnam;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = 'SELECT joketext, jokedate, image FROM joke_pic';
    $jokes = $pdo->query($sql);
} catch (PDOException $e) {
    $error = 'Unable to connect to the database server: ' . $e->getMessage();
}
include 'templates/jokes.html.php';
