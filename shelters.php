<?php
include 'includes/Functions.php';

try {
	include 'includes/DatabaseConnection.php';
	include 'includes/DatabaseFunctions.php';

	$title = 'Shelters';
	$output = loadTemplate('shelters.html.php', ['shelters' => sheltersWithPetCount($pdo)]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include 'templates/layout.html.php';
