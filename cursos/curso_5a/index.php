<?php
// 1) Iniciar sesión y cargar configuración/funciones
session_start();
require_once __DIR__ . '/../../scripts/config.php';
require_once __DIR__ . '/../../scripts/funciones.php';

// 2) Verificar sesión activa; si no, redirigir al login principal
if (!estaAutenticado()) {
    // Debe apuntar siempre a http://localhost/proferomi/index.php
    header('Location: /proferomi/index.php');
    exit();
}

// 3) (Opcional) Preparar datos PHP si fuera necesario
//    En este caso, la lógica de tareas/notas la maneja JS (curso_5a.js), así que no hay marcadores que reemplazar.

// 4) Cargar la plantilla HTML que está en la misma carpeta que este index.php
$html = file_get_contents(__DIR__ . '/index.html');

// 5) Imprimir el HTML directamente
echo $html;
