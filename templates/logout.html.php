<?php
// Shown when logout.php is opened with a plain link (GET): logging out needs the button below (POST + CSRF token).
?>
<section class="panel narrow small center">
	<h1>Log out</h1>
	<p>Do you want to log out of PawsHome?</p>
	<form action="logout.php" method="post" class="form">
		<?=csrfField()?>
		<button class="btn btn-block" type="submit">Log out</button>
	</form>
	<p><a href="myaccount.php">Stay logged in</a></p>
</section>
