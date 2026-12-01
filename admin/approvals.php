<?php
// Admin review queue: approve or reject listings (controller).
include '../includes/Functions.php';
requireAdmin();

try {
	include '../includes/DatabaseConnection.php';
	include '../includes/DatabaseFunctions.php';

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		requireCsrfToken('approvals.php');
		$pet = findById($pdo, 'pet', 'id', getValue($_POST, 'id', 0));
		$decision = getValue($_POST, 'decision');
		$note = getValue($_POST, 'reviewnote');

		if (!$pet) {
			setFlash('That pet could not be found.', 'error');
		} elseif ($decision == 'Approved') {
			update($pdo, 'pet', 'id', ['id' => $pet['id'], 'approval' => 'Approved', 'reviewnote' => null]);
			setFlash($pet['name'] . ' has been approved and is now on the public site.');
		} elseif ($decision == 'Rejected') {
			// The owner sees this text, so a reason is required
			if (strlen($note) < 5 || strlen($note) > 255) {
				setFlash('Please give a reason for rejecting ' . $pet['name'] . ' (5 to 255 characters).', 'error');
			} else {
				update($pdo, 'pet', 'id', ['id' => $pet['id'], 'approval' => 'Rejected', 'reviewnote' => $note]);
				setFlash($pet['name'] . ' has been rejected. The owner can see your reason and edit the listing.');
			}
		}
		redirect('approvals.php');
	}

	$title = 'Listings to review';
	$output = loadTemplate('admin/approvals.html.php', ['pets' => pendingPets($pdo)]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include '../templates/admin_layout.html.php';
