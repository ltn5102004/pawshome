<?php
include 'includes/DatabaseConnection.php';
try{
    if(isset($_POST['joketext'])){

        $sql = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
        $stmt = $connection->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':id', $_POST['jokeid']);
        $stmt->execute();
        header('Location: jokes.php');
        exit;
    } else {
        $sql = 'SELECT id, joketext FROM joke WHERE id = :id';
        $stmt = $connection->prepare($sql);
        $stmt->bindValue(':id', $_GET['id']);
        $stmt->execute();
        $joke = $stmt->fetch();
        $title = 'Edit joke';

        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    }
}

catch (PDOException $e) {
    $title = 'error has occurred';
    $output = 'Error editing joke: ' . $e->getMessage();
}

include 'templates/layout.html.php';
