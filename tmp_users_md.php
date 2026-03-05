<?php
$dbPath = __DIR__ . '/database/database.sqlite';
$pdo = new PDO('sqlite:' . $dbPath);
$stmt = $pdo->query("SELECT id_usuario, nombre_completo, email, oficio, descripcion, ubicacion_nombre, avatar FROM usuarios_sistema LIMIT 10");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($rows)) {
    echo "No hay registros en la tabla usuarios_sistema.\n";
} else {
    echo "| ID | Nombre Completo | Correo | Oficio | Descripción | Ubicación | Avatar |\n";
    echo "|---|---|---|---|---|---|---|\n";
    foreach ($rows as $row) {
        $nombre = $row['nombre_completo'];
        $oficio = $row['oficio'] ?: 'NULL';
        $desc = $row['descripcion'] ? substr(str_replace(["\r", "\n"], " ", $row['descripcion']), 0, 30) . '...' : 'NULL';
        $ubb = $row['ubicacion_nombre'] ?: 'NULL';
        $avt = $row['avatar'] ?: 'NULL';
        echo sprintf(
            "| %d | %s | %s | %s | %s | %s | %s |\n",
            $row['id_usuario'],
            $nombre,
            $row['email'],
            $oficio,
            $desc,
            $ubb,
            $avt
        );
    }
}
