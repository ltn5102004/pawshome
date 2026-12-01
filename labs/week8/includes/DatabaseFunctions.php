<?php
function totalJokes($connection) {
    $query = $connection->prepare('SELECT COUNT(*) FROM joke');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}
