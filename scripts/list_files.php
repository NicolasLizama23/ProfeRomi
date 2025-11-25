<?php
// scripts/list_files.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';   // tu conexión a BD (aunque aquí no la usemos para listar archivos)

// Capturamos el parámetro "curso" que llega vía GET
$curso = $_GET['curso'] ?? '';

// Sólo aceptamos los cursos válidos
$valoresPermitidos = ['5A', '5B', '6C', '7B', '8A'];
if (!in_array($curso, $valoresPermitidos)) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Curso inválido.'
    ]);
    exit;
}

// Ruta absoluta al directorio donde guardamos los archivos de ese curso
$uploadsDir = __DIR__ . '/../uploads/' . $curso;

// Ruta base (relativa al webroot) para construir los enlaces de descarga
// Al usarlo en HTML, quedará algo como: <a href="uploads/5A/archivo.pdf">…
$httpBase = "uploads/$curso";

$lista = [];

// 1) Verificamos que la carpeta exista y sea realmente un directorio
if (!is_dir($uploadsDir)) {
    echo json_encode([
        'status'  => 'error',
        'message' => "La carpeta de uploads para el curso $curso no existe."
    ]);
    exit;
}

// 2) Leemos el contenido con scandir
$archivos = scandir($uploadsDir);

// 3) Recorremos cada elemento (omitimos "." y "..")
foreach ($archivos as $nombre) {
    if ($nombre === '.' || $nombre === '..') continue;

    // Opcional: podrías filtrar por extensión si sólo quieres listar ciertos tipos de archivos
    // Ejemplo: if (!preg_match('/\.(pdf|docx|jpg)$/i', $nombre)) continue;

    // Construimos la URL relativa que usará el <a href="…"> para descargar
    $rutaRelativa = $httpBase . '/' . $nombre;

    $lista[] = [
        'nombre_original' => $nombre,     // nombre que mostrará el usuario
        'nombre_guardado'  => $nombre,     // nombre del archivo en disco (podría ser distinto si los renombras al subir)
        'ruta_archivo'     => $rutaRelativa // ruta para que el navegador lo descargue
    ];
}

// 4) Devolvemos el JSON con status "ok" y el array de archivos
echo json_encode([
    'status' => 'ok',
    'files'  => $lista
]);



