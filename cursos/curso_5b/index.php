<?php
// proferomi/cursos/curso_5b/index.php

session_start();
require_once __DIR__ . '/../../scripts/config.php';
require_once __DIR__ . '/../../scripts/funciones.php';

// 2) Si no hay sesión válida, redirigir al login principal
if (!estaAutenticado()) {
    // En LOCAL: login está en http://localhost/proferomi/index.php
    header('Location: /proferomi/index.php');
    exit();

    // HOSTING (si tu proyecto está en /ProfeRomi/):
    // header('Location: /ProfeRomi/proferomi/index.php');
    // exit();

    // HOSTING (si solo subiste “proferomi/” a la raíz):
    // header('Location: /index.php');
    // exit();
}

// 3) (Opcional) Prepara datos PHP si necesitas, pero toda la lógica la hace curso_5b.js.

// 4) Cargar el HTML que está en la misma carpeta (no uses rutas con “curso_5b/curso_5b”)
$html = file_get_contents(__DIR__ . '/index.html');

// 5) Imprimir el contenido al navegador
echo $html;








