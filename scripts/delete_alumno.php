<?php
// ruta: /scripts/delete_alumno.php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

if (!isset($_POST['alumnoId'])) {
    echo json_encode(['status' => 'error', 'message' => 'Falta alumnoId.']);
    exit;
}

$alumnoId = (int)$_POST['alumnoId'];

try {
    // Borramos de alumnos; si existe FOREIGN KEY ON DELETE CASCADE, automáticamente se eliminan de tareas y notas,
    // si no, deberías borrar manualmente de tareas y notas antes.
    $stmt = $pdo->prepare("DELETE FROM alumnos WHERE id = ?");
    $stmt->execute([$alumnoId]);

    echo json_encode(['status' => 'ok']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

