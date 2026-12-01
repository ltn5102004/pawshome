<?php
include '../includes/Functions.php';
requireAdmin();

try {
	include '../includes/DatabaseConnection.php';
	include '../includes/DatabaseFunctions.php';

	if (isset($_POST['delete'])) {
		requireCsrfToken('messages.php');
		delete($pdo, 'message', 'id', getValue($_POST, 'delete', 0));
		setFlash('The message has been deleted.');
		redirect('messages.php');
	}

	$messages = query($pdo, 'SELECT * FROM message ORDER BY datesent DESC')->fetchAll();

	$title = 'Contact messages';
	$output = loadTemplate('admin/messages.html.php', ['messages' => $messages]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include '../templates/admin_layout.html.php';
