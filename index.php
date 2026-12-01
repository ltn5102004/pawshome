<?php
include 'includes/Functions.php';

try {
	include 'includes/DatabaseConnection.php';
	include 'includes/DatabaseFunctions.php';

	$title = 'Adopt a pet';
	$output = loadTemplate('home.html.php', [
		'latest' => latestPets($pdo, 4),
		'favouriteIds' => isLoggedIn() ? favouriteIds($pdo, currentUserId()) : [],
		'totalPets' => countPets($pdo),   // approved pets only
		'available' => totalPetsByStatus($pdo, 'Available'),
		'adopted' => totalPetsByStatus($pdo, 'Adopted'),
		'totalShelters' => total($pdo, 'shelter')
	]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include 'templates/layout.html.php';
