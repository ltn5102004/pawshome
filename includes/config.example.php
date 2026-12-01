<?php
// Settings that change from one server to another. This example file is in GitHub.
// To install: copy it to includes/config.php and put the real values there. config.php is listed in
// .gitignore, so real passwords never go to GitHub. If config.php is missing, this example is used
// (it works with a fresh XAMPP: user root, no password).

// 'development' shows PHP and database error details on the page; 'production' only shows a short
// message to the visitor and writes the details to the server error log.
define('APP_ENV', 'production');

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'petadopt');
define('DB_USER', 'root');
define('DB_PASS', '');

// Address of the site, used to build links inside emails (password reset). It is fixed here on purpose:
// building it from the Host header would let an attacker send people a reset link to his own site.
define('SITE_URL', 'http://localhost/comp1841/coursework');

// Address of the system administrator (contact form messages and the From line of emails)
define('ADMIN_EMAIL', 'admin@pawshome.test');

// true on a live server with an SSL certificate: every http:// address is sent to https://
define('FORCE_HTTPS', false);
