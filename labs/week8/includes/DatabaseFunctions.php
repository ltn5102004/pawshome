<?php
// Function library - Week 8 lecture slides 43-46 (COMP1841)
// $pdo is passed in as an argument because functions cannot see global variables
function totalJokes($pdo) {
    $query = $pdo->prepare('SELECT COUNT(*) FROM joke');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}
