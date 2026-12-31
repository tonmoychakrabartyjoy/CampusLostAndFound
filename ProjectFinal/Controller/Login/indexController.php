<?php

require_once __DIR__ . '/../../Model/Login/IndexModel.php';

$indexModel = new IndexModel();
$items = $indexModel->getRecentItems();

require_once __DIR__ . '/../../View/Login/index.php';

?>
