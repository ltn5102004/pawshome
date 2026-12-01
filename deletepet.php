<?php
include 'includes/Functions.php';
requireLogin();

try {
	include 'includes/DatabaseConnection.php';
	include 'includes/DatabaseFunctions.php';

	// Delete only works from a form (POST), never from a link
	if ($_SERVER['REQUEST_METHOD'] != 'POST') {
		redirect('pets.php');
	}
	requireCsrfToken('pets.php');

	$pet = findById($pdo, 'pet', 'id', getValue($_POST, 'id', 0));

	if ($pet && canManagePet($pet)) {
		delete($pdo, 'pet', 'id', $pet['id']);
		// Remove the photo from the server as well
		deleteImage($pet['image']);
		setFlash($pet['name'] . ' has been deleted.');
	} else {
		setFlash('You cannot delete that pet.', 'error');
	}

	// Go back to the page the user came from (admin list or my account)
	$back = $_POST['back'] ?? 'myaccount.php';
	redirect($back == 'admin' ? 'admin/pets.php' : 'myaccount.php');
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include 'templates/layout.html.php';
