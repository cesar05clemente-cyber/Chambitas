<?php
$dbPath = __DIR__ . '/database/database.sqlite';
$pdo = new PDO('sqlite:' . $dbPath);
$stmt = $pdo->query("SELECT * FROM usuarios_sistema LIMIT 10");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($rows)) {
    echo "No hay registros en la tabla usuarios_sistema.\n";
} else {
    foreach ($rows as $index => $row) {
        echo "--- Usuario " . ($index + 1) . " ---\n";
        foreach ($row as $column => $value) {
            echo str_pad($column, 25) . ": " . $value . "\n";
        }
        echo "\n";
    }
}
