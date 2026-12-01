<?php
include '../includes/Functions.php';
requireAdmin();

try {
	include '../includes/DatabaseConnection.php';
	include '../includes/DatabaseFunctions.php';

	$item = ['id' => '', 'name' => ''];
	$errors = [];

	if (isset($_GET['edit'])) {
		$item = findById($pdo, 'species', 'id', getValue($_GET, 'edit', 0)) ?: $item;
	}

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		requireCsrfToken('species.php');
	}

	if (isset($_POST['delete'])) {
		try {
			delete($pdo, 'species', 'id', getValue($_POST, 'delete', 0));
			setFlash('The species has been deleted.');
		} catch (PDOException $e) {
			setFlash('Some pets still use this species, so it cannot be deleted.', 'error');
		}
		redirect('species.php');
	}

	if (isset($_POST['species'])) {
		$item = ['id' => getValue($_POST['species'], 'id'), 'name' => getValue($_POST['species'], 'name')];

		if ($item['name'] == '' || strlen($item['name']) > 50) {
			$errors[] = 'Please enter a species name (up to 50 characters).';
		}

		if (empty($errors)) {
			try {
				if ($item['id'] == '') {
					insert($pdo, 'species', ['name' => $item['name']]);
					setFlash($item['name'] . ' has been added.');
				} else {
					update($pdo, 'species', 'id', ['id' => $item['id'], 'name' => $item['name']]);
					setFlash($item['name'] . ' has been updated.');
				}
				redirect('species.php');
			} catch (PDOException $e) {
				// The name column is UNIQUE
				$errors[] = 'That species already exists.';
			}
		}
	}

	$title = 'Manage species';
	$output = loadTemplate('admin/species.html.php', [
		'speciesList' => speciesWithPetCount($pdo),
		'item' => $item,
		'errors' => $errors
	]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include '../templates/admin_layout.html.php';
