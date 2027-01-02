<?php $current = "taxonomy"; include(__DIR__ . "/../partials/header.php"); ?>
<div class="page-header"><h2>Campus Locations &amp; Item Categories</h2><p class="subtitle">Right-click a row for its actions.</p></div>
<div class="content-card">
	<h3>Add New Entry</h3>
	<form method="post" action="taxonomyController.php" class="form-row">
		<input type="hidden" name="token" value="<?php echo e($_SESSION['token']) ?>">
		<input type="hidden" name="action" value="add">
		<div class="form-group"><label for="type">Type</label>
			<select id="type" name="type" required>
				<option value="">-- Select --</option><option value="location">Location</option><option value="category">Category</option>
			</select></div>
		<div class="form-group"><label for="name">Name</label><input type="text" id="name" name="name" minlength="2" maxlength="100" required></div>
		<button type="submit" class="btn-primary">Add</button>
	</form>
</div>
<?php foreach (["location" => $locations, "category" => $categories] as $type => $rows) { ?>
<div class="content-card">
	<h3><?php echo $type === "location" ? "Campus Locations" : "Item Categories" ?></h3>
	<table class="admin-table">
		<tr><th>Name</th><th>Status</th><th>Actions</th></tr>
		<?php foreach ($rows as $row) { ?>
		<tr class="has-menu">
			<td>
				<form method="post" action="taxonomyController.php" class="inline">
					<input type="hidden" name="token" value="<?php echo e($_SESSION['token']) ?>">
					<input type="hidden" name="action" value="rename">
					<input type="hidden" name="type" value="<?php echo $type ?>">
					<input type="hidden" name="id" value="<?php echo (int) $row['id'] ?>">
					<input type="text" name="name" value="<?php echo e($row['name']) ?>" aria-label="Name" required>
					<button type="submit" class="btn-action btn-edit">Rename</button>
				</form>
			</td>
			<td><span class="badge <?php echo $row['status'] === "Active" ? "badge-active" : "badge-deactivated" ?>"><?php echo e($row['status']) ?></span></td>
			<td>
				<button type="button" class="btn-action btn-edit toggle" data-type="<?php echo $type ?>" data-id="<?php echo (int) $row['id'] ?>">Change status</button>
				<?php if ($type === "category") { ?>
				<form method="post" action="taxonomyController.php" class="inline" data-confirm="Delete this category? Its items will become uncategorised.">
					<input type="hidden" name="token" value="<?php echo e($_SESSION['token']) ?>">
					<input type="hidden" name="action" value="delete">
					<input type="hidden" name="type" value="category">
					<input type="hidden" name="id" value="<?php echo (int) $row['id'] ?>">
					<button type="submit" class="btn-action btn-delete">Delete</button>
				</form>
				<?php } ?>
			</td>
		</tr>
		<?php } ?>
	</table>
</div>
<?php } include(__DIR__ . "/../partials/footer.php"); ?>
