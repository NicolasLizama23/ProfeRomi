<?php
// scripts/funciones.php

// ─────────────────────────────────────────────────────────────
// 1) INCLUIR CONFIG (y asumir session_start() ya se ejecutó)
// ─────────────────────────────────────────────────────────────
// Como en index.php ya hicimos session_start(), aquí solo
// necesitamos el config para la conexión PDO y otras opciones.
require_once __DIR__ . '/config.php';

/**
 * generarTokenCSRF
 * ─────────────────────────────────────────────────────────────
 * Crea (si aún no existe) un token aleatorio en sesión
 * para evitar ataques CSRF.
 */
function generarTokenCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        // 32 bytes random -> 64 caracteres hexadecimales
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * verificarTokenCSRF
 * ─────────────────────────────────────────────────────────────
 * Compara (en tiempo seguro) el token recibido con el de la 
 * sesión. Devuelve true si coinciden, false en caso contrario.
 */
function verificarTokenCSRF(string $token): bool {
    if (empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * escribirLogLogin
 * ─────────────────────────────────────────────────────────────
 * Guarda en un archivo de texto cada intento de login,
 * indicando fecha, IP, usuario y estado (EXITOSO o FALLIDO).
 * 
 * RUTAS de archivo:
 *   - En LOCAL: puede apuntar a ../logs/login.log (carpeta logs/ 
 *     dentro de tu proyecto). Asegúrate de que exista y tenga
 *     permisos de escritura (chmod 755 o 775).  
 *   - En HOSTING: si no se permite crear archivos en esa ruta,
 *     puedes cambiarla por un path absoluto fuera de webroot
 *     o enviar los logs a syslog usando error_log().  
 */
function escribirLogLogin($usuario, $estado) {
    // 1) Obtener IP (o 'desconocida' si no está disponible)
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';

    // 2) Fecha y hora actual (en zona horaria del servidor)
    $fecha = date("Y-m-d H:i:s");

    // 3) Línea a escribir en el log
    $linea = "[$fecha] IP: $ip | Usuario: $usuario | Estado: $estado" . PHP_EOL;

    // 4) RUTA absoluta o relativa al archivo de log
    //    En LOCAL, esto apunta a /tuProyecto/logs/login.log
    $rutaLog = __DIR__ . '/ProfeRomi/logs/login.log';

    // Agregar una verificación de existencia de carpeta/archivo:
    if (!is_dir(dirname($rutaLog))) {
        // En LOCAL: crea la carpeta logs si no existe
        // chmod 0755 para que sea escribible
        mkdir(dirname($rutaLog), 0755, true);
    }

    // Finalmente, escribimos; en hosting puede fallar si no hay permisos.
    // Podemos envolverlo en try-catch para no romper la aplicación:
    try {
        file_put_contents($rutaLog, $linea, FILE_APPEND);
    } catch (Exception $e) {
        // En HOSTING, si no se permite escribir en disco, 
        // capturamos la excepción y redirigimos a error_log()
        error_log("No se pudo escribir en log de login: " . $e->getMessage());
    }
}

/**
 * estaAutenticado
 * ─────────────────────────────────────────────────────────────
 * Devuelve true si ya existe $_SESSION['user_id'], false si no.
 */
function estaAutenticado(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * protegerRuta
 * ─────────────────────────────────────────────────────────────
 * Llamar al inicio de cada página privada. Si no hay sesión activa,
 * redirige al login (ruta relativa o absoluta).
 * 
 * En LOCAL pueden usar "/index.php" o "index.php".
 * En HOSTING asegúrate de que la ruta sea correcta (p.ej. "/login.php"
 * o bien "https://tudominio.com/login.php").
 */
function protegerRuta() {
    if (!estaAutenticado()) {
        // En LOCAL, si tu login está en index.php:
        header("Location: /proferomi/index.php");
        exit;
        
        // En HOSTING, si tu login está en /auth/login.php:
        // header("Location: https://tudominio.com/login.php");
        // exit;
    }
}
