<?php
try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $sql = 'SELECT joke.id, joketext, jokedate, name, email, categoryName FROM joke
    LEFT JOIN author ON joke.authorid = author.id
    INNER JOIN category ON joke.categoryid = category.id';
    $jokes = $connection->query($sql);
    $title = 'Joke list';
    $totalJokes = totalJokes($connection);

    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';
