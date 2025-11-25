<?php
// proferomi/cursos/curso_6c/index.php

session_start();
require_once __DIR__ . '/../../scripts/config.php';
require_once __DIR__ . '/../../scripts/funciones.php';

// 1) Verificar sesión activa; si no, redirigir al login principal
if (!estaAutenticado()) {
    header('Location: /proferomi/index.php');
    exit();

    // Si lo subes a hosting dentro de /ProfeRomi/, en vez usas:
    // header('Location: /ProfeRomi/proferomi/index.php');
    // exit();
}

// 2) Cargar la plantilla HTML que está en la misma carpeta
$html = file_get_contents(__DIR__ . '/index.html');

// 3) Imprimir el contenido
echo $html;








