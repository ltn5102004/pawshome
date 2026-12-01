<section class="panel narrow">
	<h1>Contact the administrator</h1>
	<p>Questions about a pet, a shelter or your account? Send a message and the PawsHome administrator will reply by email.</p>

	<?php include __DIR__ . '/errors.html.php'; ?>

	<form action="contact.php" method="post" class="form">
		<?=csrfField()?>
		<div class="field">
			<label for="name">Your name <span class="required" aria-hidden="true">*</span></label>
			<input type="text" id="name" name="name" value="<?=html($contact['name'])?>" required maxlength="100" autocomplete="name">
		</div>
		<div class="field">
			<label for="email">Your email <span class="required" aria-hidden="true">*</span></label>
			<input type="email" id="email" name="email" value="<?=html($contact['email'])?>" required maxlength="255" autocomplete="email">
		</div>
		<div class="field">
			<label for="subject">Subject <span class="required" aria-hidden="true">*</span></label>
			<input type="text" id="subject" name="subject" value="<?=html($contact['subject'])?>" required maxlength="150">
		</div>
		<div class="field">
			<label for="body">Message <span class="required" aria-hidden="true">*</span></label>
			<textarea id="body" name="body" rows="6" required minlength="10" maxlength="2000" data-counter><?=html($contact['body'])?></textarea>
		</div>
		<button class="btn" type="submit">Send message</button>
	</form>
</section>
