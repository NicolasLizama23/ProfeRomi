<?php
// index.php

// ─────────────────────────────────────────────────────────────
// 1) INICIAR SESIÓN (SESSION)
// ─────────────────────────────────────────────────────────────
// En LOCAL: queremos que session_start() se ejecute para
// usar $_SESSION en autenticación y CSRF.
// En HOSTING: también se debe mantener, pues el manejo de sesión
// es igual en ambos entornos.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
// ─────────────────────────────────────────────────────────────
// 2) INCLUIR CONFIGURACIÓN Y FUNCIONES
// ─────────────────────────────────────────────────────────────
// El archivo config.php contiene VARIABLES DE CONEXIÓN a la BD
// y el bloque PDO. Si quieres centralizar session_start() ahí,
// podrías moverlo, pero en este ejemplo lo dejamos aquí.
require_once __DIR__ . '/scripts/config.php';
require_once __DIR__ . '/scripts/funciones.php';

// ─────────────────────────────────────────────────────────────
// 3) REDIRECCIÓN SI YA ESTÁ AUTENTICADO
// ─────────────────────────────────────────────────────────────
// Esta función (estaAutenticado) viene de funciones.php y
// revisa si existe $_SESSION['user_id'].
if (estaAutenticado()) {
    header('Location: dashboard.php');
    exit();
}

// ─────────────────────────────────────────────────────────────
// 4) ACTIVAR REPORTES DE ERROR (solo en DESARROLLO LOCAL)
// ─────────────────────────────────────────────────────────────
// En LOCAL conviene ver todos los errores / warnings para
// depurar rápido. Al subir a hosting, coméntalas o cámbialas
// por la versión de producción (ver bloque HOSTING más abajo).


/*===========================================
  BLOQUE DE HOSTING (DESACTIVAR EN PRODUCCIÓN)
===========================================*/
/*
  // Cuando migres a un servidor real, COMENTA las tres líneas
  // de arriba (display_errors, display_startup_errors, error_reporting)
  // y descomenta las siguientes para que no se muestren errores al usuario:

  // ini_set('display_errors', 0);
  // ini_set('display_startup_errors', 0);
  // error_reporting(0);
*/

// ─────────────────────────────────────────────────────────────
// 5) PROCESAR FORMULARIO (LOGIN)
// ─────────────────────────────────────────────────────────────
// Si el método es POST, procesamos formulario de login:
$error_alert     = '';
$username_input  = '';
$csrf_token      = generarTokenCSRF(); // viene de funciones.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) RECUPERAR VALORES DEL FORMULARIO
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';
    $token_input    = $_POST['csrf_token'] ?? '';

    // 2) VERIFICAR CSRF
    if (!verificarTokenCSRF($token_input)) {
        $error_alert = '<div class="alert alert-danger">Token CSRF inválido. Inténtalo de nuevo.</div>';
    } else {
        // 3) CONSULTA A LA BD PARA CHEQUEAR USUARIO
        // Ejemplo usando PDO ($pdo viene de config.php):
        $stmt = $pdo->prepare('SELECT id, username, password FROM usuarios WHERE username = :usr');
        $stmt->execute([':usr' => $username_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password_input, $user['password'])) {
            // 5.4) LOGIN CORRECTO: guardar en sesión y redirigir
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Registrar en log (función de funciones.php)
            escribirLogLogin($user['username'], 'EXITOSO');

            header('Location: dashboard.php');
            exit();
        } else {
            // 5.5) LOGIN FALLIDO
            escribirLogLogin($username_input, 'FALLIDO');
            $error_alert = '<div class="alert alert-danger">Usuario o contraseña incorrectos.</div>';
        }
    }
}

// ─────────────────────────────────────────────────────
// ESCANEO DE GIFS (parte nueva para el overlay)
// ─────────────────────────────────────────────────────

// Definimos la ruta física a la carpeta de GIFs en el servidor
//    LOCAL: normalmente estará en C:\xampp\htdocs\proferomi\assets\gifs\
$rutaFisicaGifs = __DIR__ . '/assets/gifs';

//  Leemos todos los archivos dentro de esa carpeta,
//    filtrando sólo los que terminen en .gif (o .GIF si prefieres)
$archivos = [];
if (is_dir($rutaFisicaGifs)) {
    $todos = scandir($rutaFisicaGifs);
    foreach ($todos as $nombre) {
        // Evitar '.' y '..' y sólo admitir .gif
        if (in_array($nombre, ['.', '..'])) continue;
        $ext = pathinfo($nombre, PATHINFO_EXTENSION);
        if (strtolower($ext) === 'gif') {
            $archivos[] = $nombre;
        }
    }
}

//  Construimos un arreglo de rutas URL que pueda usar el navegador.
//    Cada elemento será algo como "/proferomi/assets/gifs/miarchivo.gif"
$gifPaths = array_map(function($fichero) {
    return '/proferomi/assets/gifs/' . $fichero;
}, $archivos);

//  Codificamos a JSON para inyectarlo luego en JS
$gif_json = json_encode(array_values($gifPaths), JSON_UNESCAPED_SLASHES);

// ─────────────────────────────────────────────────────
// FIN DE ESCANEO DE GIFS
// ─────────────────────────────────────────────────────


// ─────────────────────────────────────────────────────────────
// 7) CARGAR LA VISTA (HTML) Y REMPLAZAR MARCADORES
// ─────────────────────────────────────────────────────────────
// Suponemos que tu vista principal es views/index.html y
// contiene placeholders como {{error_alert}}, {{csrf_token}}, etc.
$html = file_get_contents(__DIR__ . '/views/index.html');
$html = str_replace('{{error_alert}}',    $error_alert,    $html);
$html = str_replace('{{csrf_token}}',     htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'), $html);
$html = str_replace('{{username_input}}', htmlspecialchars($username_input, ENT_QUOTES, 'UTF-8'), $html);
$html = str_replace('{{gif_json}}',       $gif_json,       $html);

// ─────────────────────────────────────────────────────────────
// 8) ENVIAR HTML AL NAVEGADOR
// ─────────────────────────────────────────────────────────────
echo $html;
