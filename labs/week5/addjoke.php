<?php
if(isset($_POST['joketext'])){
    try{
        include 'includes/DatabaseConnection.php';

        $sql = 'INSERT INTO joke SET
        joketext = :joketext,
        jokedate = CURDATE(),
        authorid = :authorid,
        categoryid = :categoryid';
        $stmt = $connection->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':authorid', $_POST['authorid']);
        $stmt->bindValue(':categoryid', $_POST['categoryid']);
        $stmt->execute();
        header('location: jokes.php');
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
}else{
    try{
        include 'includes/DatabaseConnection.php';

        $sql_a = 'SELECT id, name FROM author';
        $authors = $connection->query($sql_a);
        $sql_c = 'SELECT id, categoryName FROM category';
        $categories = $connection->query($sql_c);
        $title = 'Add a new joke';

        ob_start();
        include 'templates/addjoke.html.php';
        $output = ob_get_clean();
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
}
include 'templates/layout.html.php';
