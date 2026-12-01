<?php
// Log out (controller).
// LIM-01 fix (22 Nov 2026): logging out changes state, so it only happens on a POST with the CSRF token.
// A plain link (GET) - for example an <img src="logout.php"> on another site - can no longer log people out;
// it shows a small page with a "Log out" button instead.
include 'includes/Functions.php';   // starts the session (session_start)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	requireCsrfToken('index.php');
	// The three steps (unset, delete the cookie, destroy) are in logOut() in includes/Functions.php.
	// session_regenerate_id inside it gives the fresh session a new id.
	logOut();
	setFlash('You have been logged out.');
	redirect('index.php');
}

if (!isLoggedIn()) {
	redirect('index.php');
}

$title = 'Log out';
$output = loadTemplate('logout.html.php', []);
include 'templates/layout.html.php';
