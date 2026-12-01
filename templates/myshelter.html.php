<nav class="breadcrumb" aria-label="Breadcrumb">
	<a href="myaccount.php">My account</a> <span aria-hidden="true">/</span> <span aria-current="page">Shelter details</span>
</nav>

<h1>Shelter details</h1>

<section class="panel narrow" aria-labelledby="shelter-heading">
	<h2 id="shelter-heading"><?=html($shelter['name'])?></h2>
	<p class="meta">
		<?php if ($shelter['verified']): ?>
			<span class="badge badge-verified"><span aria-hidden="true">&#10003;</span> Verified shelter</span>
		<?php else: ?>
			<span class="badge badge-unverified">Not yet verified</span>
		<?php endif; ?>
		Only the PawsHome team can change the shelter name and the verified badge.
	</p>

	<?php include __DIR__ . '/errors.html.php'; ?>

	<form action="myshelter.php" method="post" class="form">
		<?=csrfField()?>
		<div class="field">
			<label for="city">City <span class="required" aria-hidden="true">*</span></label>
			<input type="text" id="city" name="city" value="<?=html($shelter['city'])?>" required maxlength="100" autocomplete="address-level2">
		</div>
		<div class="field">
			<label for="email">Email for adoption requests <span class="required" aria-hidden="true">*</span></label>
			<input type="email" id="email" name="email" value="<?=html($shelter['email'])?>" required maxlength="255" aria-describedby="email-hint">
			<p class="hint" id="email-hint">New adoption requests for your shelter's pets are emailed to this address.</p>
		</div>
		<div class="field">
			<label for="phone">Phone <span class="required" aria-hidden="true">*</span></label>
			<input type="tel" id="phone" name="phone" value="<?=html($shelter['phone'])?>" required pattern="[0-9 +()\-]{6,30}" autocomplete="tel">
		</div>
		<div class="form-actions">
			<button class="btn" type="submit">Save shelter details</button>
			<a class="btn btn-outline" href="myaccount.php#shelter-pets">Cancel</a>
		</div>
	</form>
</section>
