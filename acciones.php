<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'subir_csv' && isset($_FILES['archivo_csv']) && $_FILES['archivo_csv']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['archivo_csv']['tmp_name'];
        
        if (($handle = fopen($tmpName, 'r')) !== false) {
            $primeraLinea = fgets($handle);
            $delimitador = (substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',')) ? ';' : ',';
            rewind($handle);

            fgetcsv($handle, 1000, $delimitador);

            $stmt = $pdo->prepare("INSERT INTO presupuestos (periodo, departamento, categoria, presupuestado, real) VALUES (?, ?, ?, ?, ?)");
            $pdo->beginTransaction();

            while (($data = fgetcsv($handle, 1000, $delimitador)) !== false) {
                if (count($data) >= 5 && !empty(trim($data[0]))) {
                    $periodo = trim($data[0]);
                    $departamento = trim($data[1]);
                    $categoria = trim($data[2]);
                    $presupuestado = floatval(str_replace(['$', ','], '', $data[3]));
                    $real = floatval(str_replace(['$', ','], '', $data[4]));

                    $stmt->execute([$periodo, $departamento, $categoria, $presupuestado, $real]);
                }
            }
            $pdo->commit();
            fclose($handle);
        }
    }

    if ($accion === 'agregar_manual') {
        $periodo = trim($_POST['periodo'] ?? '');
        $departamento = trim($_POST['departamento'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $presupuestado = floatval($_POST['presupuestado'] ?? 0);
        $real = floatval($_POST['real'] ?? 0);

        if ($periodo && $departamento && $categoria) {
            $stmt = $pdo->prepare("INSERT INTO presupuestos (periodo, departamento, categoria, presupuestado, real) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$periodo, $departamento, $categoria, $presupuestado, $real]);
        }
    }

    if ($accion === 'limpiar') {
        $pdo->exec("DELETE FROM presupuestos");
    }

    if ($accion === 'restaurar_ejemplo') {
        $pdo->exec("DELETE FROM presupuestos");
        @unlink(__DIR__ . '/variaciones.sqlite');
    }
}

header("Location: index.php");
exit;
