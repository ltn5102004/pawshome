<?php
include 'includes/Functions.php';

try {
	include 'includes/DatabaseConnection.php';
	include 'includes/DatabaseFunctions.php';

	$pet = getPet($pdo, getValue($_GET, 'id', 0));

	// A pet that is not approved yet looks exactly like a pet that does not exist (404) to everyone but its owner and admins
	if (!$pet || !canViewPet($pet)) {
		http_response_code(404);
		$title = 'Pet not found';
		$output = loadTemplate('error.html.php', ['message' => 'Sorry, we could not find that pet. It may have been removed.']);
	} else {
		$title = $pet['name'];
		$output = loadTemplate('pet.html.php', [
			'pet' => $pet,
			// LIM-04: the person's own earlier request (a rejected one can be sent again)
			'myRequest' => isLoggedIn() ? findUserRequest($pdo, $pet['id'], currentUserId()) : false,
			'favouriteIds' => isLoggedIn() ? favouriteIds($pdo, currentUserId()) : [],
			'profile' => isLoggedIn() ? findAdopterProfile($pdo, currentUserId()) : false
		]);
	}
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include 'templates/layout.html.php';
