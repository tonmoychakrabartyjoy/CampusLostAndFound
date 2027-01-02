<?php $current = "user"; include(__DIR__ . "/../partials/header.php");
function field($name, $label, $type, $form, $errors) { ?>
	<div class="form-group"><label for="<?php echo $name ?>"><?php echo $label ?></label>
		<input type="<?php echo $type ?>" id="<?php echo $name ?>" name="<?php echo $name ?>" value="<?php echo $type === "password" ? "" : e($form[$name] ?? "") ?>">
		<small class="field-error"><?php echo e($errors[$name] ?? "") ?></small></div>
<?php } ?>
<div class="page-header"><h2>User Account Management</h2><p class="subtitle">Right-click a row for its actions.</p></div>
<div class="content-card">
	<h3><?php echo $editUser ? "Edit Account" : "Create Account" ?></h3>
	<form method="post" action="userController.php" id="user-form" novalidate>
		<input type="hidden" name="token" value="<?php echo e($_SESSION['token']) ?>">
		<input type="hidden" name="action" value="save">
		<input type="hidden" name="id" value="<?php echo $editUser ? (int) $editUser['id'] : 0 ?>">
		<div class="form-row">
			<?php field("campus_id", "Campus ID", "text", $form, $errors); field("full_name", "Full Name", "text", $form, $errors); ?>
		</div>
		<div class="form-row">
			<?php field("email", "AIUB Email", "email", $form, $errors);
			field("password", $editUser ? "New Password (blank = keep)" : "Password", "password", $form, $errors); ?>
		</div>
		<div class="form-row">
		<?php foreach (["role" => ["student", "staff", "security", "admin"], "status" => ["Active", "Deactivated"]] as $name => $options) { ?>
			<div class="form-group"><label for="<?php echo $name ?>"><?php echo ucfirst($name) ?></label>
				<select id="<?php echo $name ?>" name="<?php echo $name ?>">
				<?php foreach ($options as $o) { ?>
					<option value="<?php echo $o ?>" <?php echo ($form[$name] ?? "") === $o ? "selected" : "" ?>><?php echo ucfirst($o) ?></option>
				<?php } ?>
				</select>
				<small class="field-error"><?php echo e($errors[$name] ?? "") ?></small></div>
		<?php } ?>
		</div>
		<button type="submit" class="btn-primary"><?php echo $editUser ? "Save changes" : "Create account" ?></button>
		<?php if ($editUser) { ?><a href="userController.php" class="btn-reset">Cancel</a><?php } ?>
	</form>
</div>
<div class="content-card">
	<h3>User Directory</h3>
	<form method="get" action="userController.php" class="form-row">
		<div class="form-group"><input type="search" name="q" value="<?php echo e($search) ?>" placeholder="Search name, email or campus ID"></div>
		<button type="submit" class="btn-primary">Search</button>
	</form>
	<table class="admin-table">
		<tr><th>Campus ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr>
		<?php foreach ($users as $u) { ?>
		<tr class="has-menu">
			<td><?php echo e($u['campus_id']) ?></td><td><?php echo e($u['full_name']) ?></td><td><?php echo e($u['email']) ?></td>
			<td><?php echo e(ucfirst($u['role'])) ?></td>
			<td><span class="badge <?php echo $u['status'] === "Active" ? "badge-active" : "badge-deactivated" ?>"><?php echo e($u['status']) ?></span></td>
			<td>
				<a href="userController.php?edit=<?php echo (int) $u['id'] ?>" class="btn-action btn-edit">Edit</a>
				<?php if ((int) $u['id'] !== (int) $_SESSION['user_id']) { ?>
				<button type="button" class="btn-action btn-edit toggle" data-type="user" data-id="<?php echo (int) $u['id'] ?>">Change status</button>
				<form method="post" action="userController.php" class="inline" data-confirm="Delete this account permanently?">
					<input type="hidden" name="token" value="<?php echo e($_SESSION['token']) ?>">
					<input type="hidden" name="action" value="delete">
					<input type="hidden" name="id" value="<?php echo (int) $u['id'] ?>">
					<button type="submit" class="btn-action btn-delete">Delete</button>
				</form>
				<?php } ?>
			</td>
		</tr>
		<?php } ?>
		<?php if (!$users) { ?><tr><td colspan="6">No matching users.</td></tr><?php } ?>
	</table>
</div>
<?php include(__DIR__ . "/../partials/footer.php"); ?>
