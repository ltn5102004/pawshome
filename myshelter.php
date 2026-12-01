<?php
// Shelter staff keep the details of their own shelter up to date (city, email, phone).
// The name and the "verified" badge stay with the admins: changing them would let anyone pose as another shelter.
include 'includes/Functions.php';
requireLogin();

if (!isShelterStaff()) {
	setFlash('Only shelter staff can edit shelter details.', 'error');
	redirect('myaccount.php');
}

try {
	include 'includes/DatabaseConnection.php';
	include 'includes/DatabaseFunctions.php';

	// Always the shelter of the person who is logged in - never an id sent by the browser
	$shelter = findById($pdo, 'shelter', 'id', currentShelterId());
	$errors = [];

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		requireCsrfToken('myshelter.php');
		// Only these three fields are read; a "name" or "verified" field added to the form is ignored
		foreach (['city', 'email', 'phone'] as $key) {
			$shelter[$key] = getValue($_POST, $key);
		}
		$errors = validateShelter($shelter, false);

		if (empty($errors)) {
			update($pdo, 'shelter', 'id', [
				'id' => $shelter['id'],
				'city' => $shelter['city'],
				'email' => $shelter['email'],
				'phone' => $shelter['phone']
			]);
			setFlash('The details of ' . $shelter['name'] . ' have been saved.');
			redirect('myaccount.php#shelter-pets');
		}
	}

	$title = 'Shelter details';
	$output = loadTemplate('myshelter.html.php', ['shelter' => $shelter, 'errors' => $errors]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include 'templates/layout.html.php';
