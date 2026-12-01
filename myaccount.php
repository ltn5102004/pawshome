<?php
include 'includes/Functions.php';
requireLogin();

try {
	include 'includes/DatabaseConnection.php';
	include 'includes/DatabaseFunctions.php';

	$title = 'My account';
	$favourites = favouritePets($pdo, currentUserId());
	// Requests other people sent for pets this user looks after (0 for adopters)
	$incoming = countRequestsToHandle($pdo, currentUserId(), currentShelterId());
	$myPets = array_filter(petsByUser($pdo, currentUserId()), function ($pet) {
		return !isShelterStaff() || $pet['shelterid'] != currentShelterId();
	});
	$output = loadTemplate('myaccount.html.php', [
		'role' => accountRole(!empty($myPets) || $incoming['total'] > 0),
		'incoming' => $incoming,
		'user' => currentUser(),   // includes the name and verified flag of the staff member's shelter
		'profile' => findAdopterProfile($pdo, currentUserId()),
		'favourites' => $favourites,
		// Every pet in this list is a favourite, so the heart buttons show as "saved"
		'favouriteIds' => array_column($favourites, 'id'),
		// Staff see every pet of their shelter in their own section, so those are left out of "Pets I have listed"
		'myPets' => $myPets,
		// null for people who are not shelter staff; 'approval' => 'any' includes pets that are not approved yet
		'shelterPets' => isShelterStaff() ? allPets($pdo, ['shelterid' => currentShelterId(), 'approval' => 'any', 'sort' => 'name_asc']) : null,
		'myRequests' => requestsByUser($pdo, currentUserId())
	]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include 'templates/layout.html.php';
