<?php
// ruta: /scripts/update_nota_parcial.php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

if (
  !isset($_POST['alumnoId'], $_POST['notaIndice'], $_POST['valorNota'], $_POST['curso'])
) {
  echo json_encode(['status' => 'error', 'message' => 'Faltan parámetros.']);
  exit;
}

$alumnoId  = (int) $_POST['alumnoId'];
$indice    = (int) $_POST['notaIndice'];  // debe ser 0..7
$valorNota = (float) $_POST['valorNota'];
$curso     = trim($_POST['curso']);

try {
    $stmt = $pdo->prepare("
        INSERT INTO notas_parciales (alumno_id, curso, indice, valor)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE valor = VALUES(valor)
    ");
    $stmt->execute([$alumnoId, $curso, $indice, $valorNota]);

    echo json_encode(['status' => 'ok']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}


