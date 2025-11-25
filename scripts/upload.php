<?php
// scripts/upload.php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$cursos_validos = ['5A', '5B', '6C', '7B', '8A'];
$baseUploadsDir = __DIR__ . '/../uploads';

function sanitizarNombreArchivo($nombre) {
    $nombre = trim($nombre);
    $nombre = str_replace(' ', '-', $nombre);
    return preg_replace('/[^A-Za-z0-9\.\-_]/', '', $nombre);
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido.');
    }
    if (!isset($_POST['curso']) || !in_array($_POST['curso'], $cursos_validos)) {
        throw new Exception('Curso inválido.');
    }
    $cursoDestino = $_POST['curso'];
    $destinoDir = $baseUploadsDir . '/' . $cursoDestino . '/';
    if (!is_dir($destinoDir) && !mkdir($destinoDir, 0755, true)) {
        throw new Exception('No se pudo crear carpeta de destino.');
    }
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error en subida del archivo.');
    }
    $tmpName = $_FILES['archivo']['tmp_name'];
    $nombreOriginal = $_FILES['archivo']['name'];
    $sanitizado = sanitizarNombreArchivo($nombreOriginal);

    // Si el nombre ya existe, agregamos sufijo
    $i = 1;
    $nombreFinal = $sanitizado;
    while (file_exists($destinoDir . $nombreFinal)) {
        $partes = pathinfo($sanitizado);
        $nombreFinal = $partes['filename'] . "_{$i}." . $partes['extension'];
        $i++;
    }

    $rutaDestinoCompleta = $destinoDir . $nombreFinal;
    if (!move_uploaded_file($tmpName, $rutaDestinoCompleta)) {
        throw new Exception('No se pudo mover el archivo.');
    }

    // Insertar registro en BD
    $stmt = $pdo->prepare("
        INSERT INTO archivos (curso, nombre_original, nombre_guardado, ruta_archivo)
        VALUES (:curso, :original, :guardado, :ruta)
    ");
    $rutaRelativa = "uploads/{$cursoDestino}/{$nombreFinal}";
    $stmt->execute([
        ':curso'    => $cursoDestino,
        ':original' => $nombreOriginal,
        ':guardado' => $nombreFinal,
        ':ruta'     => $rutaRelativa
    ]);

    echo json_encode([
        'status'   => 'ok',
        'message'  => 'Archivo subido correctamente.',
        'fileName' => $nombreFinal
    ]);
    exit;
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}

