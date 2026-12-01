<?php
// Connect to the database with PDO (same as the lab). The host, database name, user and password come from
// includes/config.php, so the same code runs on XAMPP and on a live server without being edited.
// The isset() check lets currentUser() in Functions.php open the connection first, so a page never opens two.
require_once is_file(__DIR__ . '/config.php') ? __DIR__ . '/config.php' : __DIR__ . '/config.example.php';
if (!isset($pdo)) {
	$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}
