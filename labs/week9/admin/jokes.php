<?php
try{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $jokes = allJokes($connection);
    $title = 'Joke list';
    $totalJokes = totalJokes($connection);

    ob_start();
    include '../templates/admin_jokes.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
