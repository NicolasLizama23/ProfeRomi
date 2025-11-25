<?php
// /scripts/add_alumno.php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

if (!isset($_POST['nombre'], $_POST['curso'])) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan parámetros.']);
    exit;
}

$nombre = trim($_POST['nombre']);
$curso  = trim($_POST['curso']);

try {
    // Sólo insertar en alumnos; no insertar nada en notas_parciales
    $stmt = $pdo->prepare("
        INSERT INTO alumnos (nombre, curso)
        VALUES (?, ?)
    ");
    $stmt->execute([$nombre, $curso]);
    echo json_encode(['status' => 'ok']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}






