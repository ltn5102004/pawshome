<?php

function query($connection, $sql, $parameters = []) {
    $query = $connection->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function getJoke($connection, $id) {
    $parameters = [':id' => $id];
    $query = query($connection, 'SELECT * FROM joke WHERE id = :id', $parameters);
    return $query->fetch();
}

function totalJokes($connection) {
    $query = query($connection, 'SELECT COUNT(*) FROM joke');
    $row = $query->fetch();
    return $row[0];
}

function allJokes($connection) {
    $jokes = query($connection, 'SELECT joke.id, joketext, jokedate, name, email, categoryName FROM joke
    LEFT JOIN author ON joke.authorid = author.id
    INNER JOIN category ON joke.categoryid = category.id');
    return $jokes->fetchAll();
}

function insertJoke($connection, $joketext, $authorid, $categoryid) {
    $query = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
    VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
    $parameters = [':joketext' => $joketext, ':authorid' => $authorid, ':categoryid' => $categoryid];
    query($connection, $query, $parameters);
}

function updateJoke($connection, $jokeId, $joketext) {
    $query = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
    $parameters = [':joketext' => $joketext, ':id' => $jokeId];
    query($connection, $query, $parameters);
}

function deleteJoke($connection, $id) {
    $parameters = [':id' => $id];
    query($connection, 'DELETE FROM joke WHERE id = :id', $parameters);
}

function allAuthors($connection) {
    $authors = query($connection, 'SELECT * FROM author');
    return $authors->fetchAll();
}

function allCategories($connection) {
    $categories = query($connection, 'SELECT * FROM category');
    return $categories->fetchAll();
}
