<?php
try {
    include 'includes/DatabaseConnection.php';

    // Slide 12: SQL query joining joke and author tables
    $sql = 'SELECT joke.id, joketext, jokedate, author.name, author.email
            FROM joke
            INNER JOIN author ON joke.authorid = author.id';
    $jokes = $pdo->query($sql);
    $title = 'Joke list';

    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';
