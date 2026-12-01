<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try{
    if(isset($_POST['joketext'])){
        insertJoke($connection, $_POST['joketext'], $_POST['authorid'], $_POST['categoryid']);
        header('location: jokes.php');
    }else{
        $authors = allAuthors($connection);
        $categories = allCategories($connection);
        $title = 'Add a new joke';

        ob_start();
        include '../templates/addjoke.html.php';
        $output = ob_get_clean();
    }
}catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
