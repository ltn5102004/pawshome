<section class="panel narrow small">
	<h1>Log in</h1>

	<?php include __DIR__ . '/errors.html.php'; ?>

	<form action="login.php" method="post" class="form">
		<?=csrfField()?>
		<div class="field">
			<label for="email">Email</label>
			<input type="email" id="email" name="email" value="<?=html($email)?>" required autocomplete="username">
		</div>
		<div class="field">
			<label for="password">Password</label>
			<input type="password" id="password" name="password" required autocomplete="current-password">
		</div>
		<button class="btn btn-block" type="submit">Log in</button>
	</form>
	<?php // LIM-03: link to the password reset (forgotpassword.php) ?>
	<p class="center"><a href="forgotpassword.php">Forgot your password?</a></p>
	<p class="center">New to PawsHome? <a href="register.php">Create an account</a></p>
</section>
