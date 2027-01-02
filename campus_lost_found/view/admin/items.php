<?php $current = "item"; include(__DIR__ . "/../partials/header.php"); ?>
<div class="page-header"><h2>Browse Active Listings</h2></div>
<div class="content-card filter-card">
	<h3>Filter Listings</h3>
	<form method="get" action="itemController.php" class="filter_form">
		<div class="form-group"><label for="q">Search</label><input type="search" id="q" name="q" value="<?php echo e($search) ?>"></div>
		<?php foreach (["category" => [$categories, $category], "location" => [$locations, $location]] as $name => $info) { ?>
		<div class="form-group"><label for="<?php echo $name ?>"><?php echo ucfirst($name) ?></label>
			<select id="<?php echo $name ?>" name="<?php echo $name ?>">
				<option value="0">All</option>
				<?php foreach ($info[0] as $row) { ?>
				<option value="<?php echo (int) $row['id'] ?>" <?php echo (int) $row['id'] === $info[1] ? "selected" : "" ?>><?php echo e($row['name']) ?></option>
				<?php } ?>
			</select></div>
		<?php } ?>
		<div class="form-group"><label for="type">Type</label>
			<select id="type" name="type">
				<option value="">All</option>
				<option value="lost" <?php echo $type === "lost" ? "selected" : "" ?>>Lost</option>
				<option value="found" <?php echo $type === "found" ? "selected" : "" ?>>Found</option>
			</select></div>
		<div class="filter_actions"><button type="submit" class="btn-primary">Apply</button><a href="itemController.php" class="btn-reset">Reset</a></div>
	</form>
</div>
<div class="catalog-stats"><span>Showing <strong><?php echo count($items) ?></strong> active items</span></div>
<div class="items-grid">
	<?php foreach ($items as $item) { ?>
	<div class="item-card">
		<span class="status-badge badge-<?php echo e($item['report_type']) ?>"><?php echo e($item['report_type']) ?></span>
		<div class="card-img-wrapper"><h1><?php echo e($item['title']) ?></h1></div>
		<div class="card-body">
			<div class="item-meta">
				<div>Code: <span><?php echo e($item['item_code']) ?></span></div>
				<div>Category: <span><?php echo e($item['category_name'] ?? "None") ?></span></div>
				<div>Location: <span><?php echo e($item['location_name'] ?? "Unknown") ?></span></div>
				<div>Date: <span><?php echo e($item['event_date']) ?></span></div>
				<div>Status: <span><?php echo e($item['status']) ?></span></div>
			</div>
			<p class="item-description"><?php echo e($item['description']) ?></p>
		</div>
	</div>
	<?php } ?>
	<?php if (!$items) { ?><div class="no-results">No listings match your search or filters.</div><?php } ?>
</div>
<?php include(__DIR__ . "/../partials/footer.php"); ?>
