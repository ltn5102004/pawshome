<?php
include '../includes/Functions.php';
requireAdmin();

try {
	include '../includes/DatabaseConnection.php';
	include '../includes/DatabaseFunctions.php';

	$title = 'Dashboard';
	// All the numbers come from dashboardData() in includes/DatabaseFunctions.php
	$output = loadTemplate('admin/dashboard.html.php', ['data' => dashboardData($pdo)]);
} catch (PDOException $e) {
	$title = 'An error has occurred';
	$output = databaseErrorPage($e);
}

include '../templates/admin_layout.html.php';
