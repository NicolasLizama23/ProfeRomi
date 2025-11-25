// logout.php
<?php
declare(strict_types=1);

// DEBUG mode: set to true for development
if (defined('DEBUG') && DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(0);
}

session_start();
require __DIR__ . '/scripts/config.php';
require __DIR__ . '/scripts/funciones.php';

// Destroy session and redirect to login
session_unset();
session_destroy();
header('Location: index.php');
exit;


// dashboard.php
<?php
declare(strict_types=1);

if (defined('DEBUG') && DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

session_start();
require __DIR__ . '/scripts/config.php';
require __DIR__ . '/scripts/funciones.php';

// Ensure user is authenticated
if (!estaAutenticado()) {
    header('Location: index.php');
    exit;
}

// Build logout button HTML
$logoutBtn = '<li class="nav-item mx-1"><a class="btn btn-outline-danger px-3 fw-bold" href="logout.php">Cerrar sesión</a></li>';

// Load and render dashboard view with logout button
$html = file_get_contents(__DIR__ . '/views/dashboard.html');
echo str_replace('{{logout_button}}', $logoutBtn, $html);
exit;


// contenidos.php
<?php
declare(strict_types=1);

if (defined('DEBUG') && DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

session_start();
require __DIR__ . '/scripts/config.php';
require __DIR__ . '/scripts/funciones.php';

// Ensure user is authenticated
if (!estaAutenticado()) {
    header('Location: index.php');
    exit;
}

// Build logout button HTML
$logoutBtn = '<li class="nav-item mx-1"><a class="btn btn-outline-danger px-3 fw-bold" href="logout.php">Cerrar sesión</a></li>';

// TODO: Handle file uploads and listing per course
// e.g. if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'], $_POST['grado'])) {
//     procesarSubida($_POST['grado'], $_FILES['archivo']);
// }
// $archivos = listarArchivos('5A');

// Load and render contenidos view with logout button\$nhtml = file_get_contents(__DIR__ . '/views/contenidos.html');
echo str_replace('{{logout_button}}', $logoutBtn, $nhtml);
exit;
