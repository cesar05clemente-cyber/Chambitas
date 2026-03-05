<?php
$dbPath = __DIR__ . '/database/database.sqlite';
$pdo = new PDO('sqlite:' . $dbPath);
$stmt = $pdo->query("PRAGMA table_info(usuarios_sistema);");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Columnas en usuarios_sistema:\n";
foreach ($rows as $row) {
    echo "- " . $row['name'] . "\n";
}
