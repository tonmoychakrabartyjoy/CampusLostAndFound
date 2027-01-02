<?php $current = "dashboard"; include(__DIR__ . "/../partials/header.php"); ?>
<div class="page-header"><h2>System Overview &amp; Audit Logs</h2></div>
<div class="metrics-grid">
	<?php foreach (["Active Users" => $metrics['users'], "Open Lost Reports" => $metrics['lost'],
		"Items in Custody" => $metrics['custody'], "Resolution Rate (this month)" => $metrics['rate'] . "%"] as $label => $value) { ?>
	<div class="metric-card"><h4><?php echo $label ?></h4><span class="metric-value"><?php echo e($value) ?></span></div>
	<?php } ?>
</div>
<div class="content-card">
	<h3>Generate Monthly Audit Snapshot</h3>
	<p>The resolution rate is for the chosen month. The other counts are as of today.</p>
	<form method="post" action="dashboardController.php" class="form-row">
		<input type="hidden" name="token" value="<?php echo e($_SESSION['token']) ?>">
		<div class="form-group"><label for="audit_month">Month</label>
			<input type="month" id="audit_month" name="audit_month" max="<?php echo date("Y-m") ?>" value="<?php echo date("Y-m") ?>" required></div>
		<div class="form-group"><label for="admin_note">Note (optional)</label>
			<input type="text" id="admin_note" name="admin_note" maxlength="500"></div>
		<button type="submit" class="btn-primary">Generate</button>
	</form>
	<a href="dashboardController.php?export=1" class="btn-reset">Download CSV</a>
	<table class="admin-table">
		<tr><th>Month</th><th>Users</th><th>Open lost</th><th>In custody</th><th>Resolved %</th><th>Note</th></tr>
		<?php foreach ($snapshots as $s) { ?>
		<tr><td><?php echo e($s['audit_month']) ?></td><td><?php echo e($s['total_users']) ?></td><td><?php echo e($s['open_lost_reports']) ?></td>
			<td><?php echo e($s['items_in_custody']) ?></td><td><?php echo e($s['resolution_rate']) ?></td><td><?php echo e($s['admin_note']) ?></td></tr>
		<?php } ?>
	</table>
</div>
<div class="content-card">
	<h3>System Audit Trail</h3>
	<table class="admin-table">
		<tr><th>Time</th><th>Administrator</th><th>Category</th><th>Details</th></tr>
		<?php foreach ($logs as $log) { ?>
		<tr><td><?php echo e($log['created_at']) ?></td><td><?php echo e($log['full_name'] ?? "Deleted user") ?></td>
			<td><?php echo e($log['action_category']) ?></td><td><?php echo e($log['details']) ?></td></tr>
		<?php } ?>
	</table>
</div>
<?php include(__DIR__ . "/../partials/footer.php"); ?>
