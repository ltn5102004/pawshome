<?php if (!empty($errors)): ?>
	<div class="alert alert-error" role="alert" id="form-errors" tabindex="-1">
		<p><strong>Please fix the following:</strong></p>
		<ul>
			<?php foreach ($errors as $error): ?>
				<li><?=html($error)?></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>
