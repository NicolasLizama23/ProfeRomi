<?php
// dashboard.php

// 1) INICIAR SESIÓN
session_start();

// 2) INCLUIR CONFIG Y FUNCIONES
require_once __DIR__ . '/scripts/config.php';
require_once __DIR__ . '/scripts/funciones.php';

// 3) VERIFICAR SESIÓN: si NO está autenticado, redirigir a index.php
if (!estaAutenticado()) {
    // LOCAL (desarrollo): index.php está en la raíz de ProfeRomi/
    header('Location: /proferomi/index.php');
    // HOSTING (producción):
    // • Si tu proyecto en hosting queda en https://midominio.com/ProfeRomi/ entonces:
    //     header('Location: /ProfeRomi/index.php');
    // • Si en hosting moviste “proferomi/” al public_html y index.php quedó en la raíz:
    //     header('Location: /index.php');
    exit();
}

// 4) PREPARAR EL BOTÓN DE “CERRAR SESIÓN” (Logout)
//    dashboard.html ya tiene el marcador {{logout_button}} en el <nav>
$logout_button = '';
if (isset($_SESSION['user_id'])) {
    // LOCAL (desarrollo): logout.php está en proferomi/logout.php
    $logout_button = '<li class="nav-item mx-1">'
                   . '<a class="btn btn-warning rounded-pill px-3 fw-bold" '
                   .    'href="/proferomi/logout.php" id="botonSalir">'
                   . 'Salir</a>'
                   . '</li>';

    // HOSTING (producción):
    // Si tu proyecto en hosting queda en /ProfeRomi/…
    /*
    $logout_button = '<li class="nav-item mx-1">'
                   . '<a class="btn btn-outline-light rounded-pill px-3 fw-bold" '
                   .    'href="/ProfeRomi/proferomi/logout.php" id="botonSalir">'
                   . 'Salir <img src="/ProfeRomi/proferomi/assets/iconos/salir.png" alt="" class="iconoSalir"></a>'
                   . '</li>';
    */
    // Si en hosting moviste “proferomi/” directamente al public_html (raíz):
    /*
    $logout_button = '<li class="nav-item mx-1">'
                   . '<a class="btn btn-outline-light rounded-pill px-3 fw-bold" '
                   .    'href="/proferomi/logout.php" id="botonSalir">'
                   . 'Salir <img src="/proferomi/assets/iconos/salir.png" alt="" class="iconoSalir"></a>'
                   . '</li>';
    */
}

// 5) CARGAR LA PLANTILLA HTML
//    En LOCAL, dashboard.html debe emplear rutas relativas (sin “/” al inicio).
//    En HOSTING, si el proyecto está en /ProfeRomi/, conserva las rutas absolutas con “/proferomi/…”.
$html = file_get_contents(__DIR__ . '/views/dashboard.html');

// 6) REEMPLAZAR MARCADORES EN LA PLANTILLA
$html = str_replace('{{logout_button}}', $logout_button, $html);

// 7) ENVIAR EL HTML FINAL AL NAVEGADOR
echo $html;




