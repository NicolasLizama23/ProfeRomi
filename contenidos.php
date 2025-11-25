<?php
// contenidos.php

// 1) Iniciar sesión y requerir config/funciones
session_start();
require_once __DIR__ . '/scripts/config.php';
require_once __DIR__ . '/scripts/funciones.php';

// 2) Verificar si está autenticado; si no, redirigir a login
if (!estaAutenticado()) {
    // LOCAL: tu index.php está en /proferomi/index.php
    header('Location: /index.php');
    exit();

    // HOSTING (si tu proyecto quedó en /ProfeRomi/):
    // header('Location: /ProfeRomi/proferomi/index.php');
    // exit();

    // HOSTING (si subiste solo proferomi/ a la raíz):
    // header('Location: /index.php');
    // exit();
}

// 3) Cargar la vista HTML (no hay placeholders dinámicos aquí)
//    El JS (js/contenidos.js) se encargará de la lógica de subir/eliminar
$html = file_get_contents(__DIR__ . '/views/contenidos.html');

// 4) (Opcional) Inyectar CSRF en formularios si lo necesitas
//    Por ejemplo, si deseas proteger la subida contra CSRF:
//    $csrf = generarTokenCSRF();
//    $html = str_replace('{{csrf_token}}', htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'), $html);

// 5) Enviar el HTML final al navegador
echo $html;




