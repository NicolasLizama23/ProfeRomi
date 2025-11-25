<?php
// scripts/delete_file.php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$cursos_validos = ['5A', '5B', '6C', '7B', '8A'];
$baseUploadsDir = __DIR__ . '/../uploads';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido.');
    }
    if (!isset($_POST['curso']) || !in_array($_POST['curso'], $cursos_validos)
        || !isset($_POST['archivo']) || empty($_POST['archivo'])) {
        throw new Exception('Parámetros incorrectos.');
    }
    $curso = $_POST['curso'];
    $nombreArchivo = basename($_POST['archivo']);
    $rutaArchivo = $baseUploadsDir . '/' . $curso . '/' . $nombreArchivo;

    if (!is_file($rutaArchivo)) {
        throw new Exception('Archivo no encontrado.');
    }
    if (!unlink($rutaArchivo)) {
        throw new Exception('No se pudo eliminar el archivo del servidor.');
    }

    $stmt = $pdo->prepare("
        DELETE FROM archivos
        WHERE curso = :curso AND nombre_guardado = :guardado
    ");
    $stmt->execute([
        ':curso'    => $curso,
        ':guardado' => $nombreArchivo
    ]);

    echo json_encode(['status' => 'ok', 'message' => 'Archivo eliminado.']);
    exit;
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}



