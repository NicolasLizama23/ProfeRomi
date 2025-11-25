<?php
/*─────────────────────────────────────────────────────────────
 | CONFIGURACIÓN DE BASE DE DATOS
 |─────────────────────────────────────────────────────────────
 |
 | En LOCAL (ej. XAMPP, WAMP, Laragon):
 |   - DB_HOST: normalmente 'localhost'
 |   - DB_USER: 'root' (por defecto)
 |   - DB_PASS: 'Baseproferomi0423' (vacío, por defecto en XAMPP)
 |   - DB_NAME: nombre exacto de tu base (como está en tu archivo .sql)
 |
 | En HOSTING (servidor remoto que te asigna el proveedor):
 |   - DB_HOST: a veces sigue siendo 'localhost', pero puede ser
 |              distinto (ej: 'mysql.tudominio.com')
 |   - DB_USER: usuario que te indique el proveedor
 |   - DB_PASS: contraseña que te indique el proveedor
 |   - DB_NAME: muchas veces llevan prefijo del hosting
 |      (ej: 'cpaneluser_proferom_proferomi')
 |
 | IMPORTANTE:
 |   - No subir al repositorio ni al host de producción
 |     este archivo con credenciales de LOCAL.
 |   - En producción (hosting), guarda datos sensibles
 |     en variables de entorno o un archivo config fuera del webroot.
 */

/*---------------------------------------------
  AJUSTE PARA ENTORNO LOCAL
---------------------------------------------*/
define('DB_HOST', 'localhost');
define('DB_USER', 'proferom_nicoadmin');
define('DB_PASS', 'Baseproferomi_');
define('DB_NAME', 'proferom_proferomi');
// En LOCAL, puedes dejar habilitado el debug para ver errores:
// ini_set('display_errors', 0);
// error_reporting(0);

/*---------------------------------------------
  AJUSTE PARA ENTORNO DE PRODUCCIÓN (HOSTING)
---------------------------------------------*/
/*
  // Si vas a subir a un hosting real, comentas las constantes de LOCAL
  // y descomentas y completas las líneas siguientes con los datos
  // que te proporcione tu proveedor:

  // define('DB_HOST', 'localhost'); // o 'mysql.tudominio.com'
  // define('DB_USER', 'usuario_hosting');
  // define('DB_PASS', 'contraseña_hosting');
  // define('DB_NAME', 'prefijouser_proferom_proferomi');

En producción, es recomendable desactivar la visualización de errores:
ini_set('display_errors', 0);
error_reporting(0);
*/

/*─────────────────────────────────────────────────────────────
 | Aquí se inicia la conexión PDO — no hace falta modificar
 | salvo que el hosting requiera otras opciones extra.
─────────────────────────────────────────────────────────────*/
var_dump(
    defined('DB_HOST') ? DB_HOST : 'DB_HOST NO definido',
    defined('DB_USER') ? DB_USER : 'DB_USER NO definido',
    defined('DB_PASS') ? DB_PASS : 'DB_PASS NO definido',
    defined('DB_NAME') ? DB_NAME : 'DB_NAME NO definido'
);
exit;
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME,
        DB_USER,
        DB_PASS,
        // Forzar uso de utf8mb4 en ambas plataformas:
        [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"]
    );
    // En LOCAL dejamos mostrar errores de PDO:
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // En HOSTING es mejor loguear y no mostrar:
    // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
} catch (PDOException $e) {
    /*──────────────────────────────────────────────────────
     | En LOCAL mostramos el mensaje para debugging:
     ──────────────────────────────────────────────────────*/
    die("Error de conexión: " . $e->getMessage());

    /*──────────────────────────────────────────────────────
     | En HOSTING, en lugar de die(), lo recomendable es:
     |   error_log("Error de conexión DB: " . $e->getMessage());
     |   exit("Error de conexión. Contacta al administrador.");
     ──────────────────────────────────────────────────────*/
}

