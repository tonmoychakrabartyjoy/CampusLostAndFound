<?php
require_once __DIR__ . '/Database.php';

$db  = new Database();
$pdo = $db->getConnection();

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

echo "<h2>Database Connected Successfully!</h2>";
echo "<p>Total tables found: <strong>" . count($tables) . "</strong></p>";
echo "<ul>";
foreach ($tables as $table) {
    echo "<li>" . htmlspecialchars($table) . "</li>";
}
echo "</ul>";
?>