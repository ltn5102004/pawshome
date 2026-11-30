<?php
// Function library - based on DatabaseFunctions.php from the Week 9 lecture (COMP1841, Moodle)
// and Butler & Yank (2017) PHP & MySQL: Novice to Ninja, pp.228-246

##REUSABLE QUERY FUNCTION##

function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

##JOKE FUNCTIONS##

function getJoke($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM joke WHERE id = :id', $parameters);
    return $query->fetch();
}

function totalJokes($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM joke');
    $row = $query->fetch();
    return $row[0];
}

// LEFT JOIN on author so jokes whose author was deleted (authorid = NULL) are still listed
function allJokes($pdo) {
    $jokes = query($pdo, 'SELECT joke.id, joketext, jokedate, name, email, categoryName FROM joke
    LEFT JOIN author ON joke.authorid = author.id
    INNER JOIN category ON joke.categoryid = category.id');
    return $jokes->fetchAll();
}

function insertJoke($pdo, $joketext, $authorid, $categoryid) {
    $query = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
    VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
    $parameters = [':joketext' => $joketext, ':authorid' => $authorid, ':categoryid' => $categoryid];
    query($pdo, $query, $parameters);
}

function updateJoke($pdo, $jokeId, $joketext) {
    $query = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
    $parameters = [':joketext' => $joketext, ':id' => $jokeId];
    query($pdo, $query, $parameters);
}

function deleteJoke($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM joke WHERE id = :id', $parameters);
}

##AUTHOR FUNCTIONS##

function allAuthors($pdo) {
    $authors = query($pdo, 'SELECT * FROM author');
    return $authors->fetchAll();
}

##CATEGORY FUNCTIONS##

function allCategories($pdo) {
    $categories = query($pdo, 'SELECT * FROM category');
    return $categories->fetchAll();
}
