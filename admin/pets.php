<?php
include '../includes/Functions.php';
requireAdmin();

try {
	include '../includes/DatabaseConnection.php';
	include '../includes/DatabaseFunctions.php';

	$title = 'Manage pets';
	$output = loadTemplate('admin/pets.html.php', ['pets' => allPets($pdo, ['approval' => 'any'])]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include '../templates/admin_layout.html.php';
