<?php
$dbFile = __DIR__ . '/variaciones.sqlite';
$esNueva = !file_exists($dbFile);

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS presupuestos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        periodo TEXT NOT NULL,
        departamento TEXT NOT NULL,
        categoria TEXT NOT NULL,
        presupuestado REAL NOT NULL,
        real REAL NOT NULL
    )");

    if ($esNueva) {
        $datosEjemplo = [
            ['2026-01', 'Producción', 'Materia Prima', 15000.00, 16250.00],
            ['2026-01', 'Producción', 'Mano de Obra Directa', 8500.00, 8200.00],
            ['2026-01', 'Logística', 'Transporte y Fletes', 4200.00, 4890.00],
            ['2026-01', 'Logística', 'Almacenaje y Empaque', 2100.00, 1950.00],
            ['2026-01', 'Operaciones', 'Mantenimiento Equipos', 3000.00, 3450.00],
            ['2026-01', 'Administración', 'Servicios y Software', 1800.00, 1800.00]
        ];

        $stmt = $pdo->prepare("INSERT INTO presupuestos (periodo, departamento, categoria, presupuestado, real) VALUES (?, ?, ?, ?, ?)");
        foreach ($datosEjemplo as $fila) {
            $stmt->execute($fila);
        }
    }
} catch (PDOException $e) {
    die("Error de conexión SQLite: " . $e->getMessage());
}
