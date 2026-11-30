<?php
/**
 * Datos de conexión a la base de datos.
 * Por defecto se usan los valores típicos de XAMPP (root sin contraseña).
 * Si necesitas otros datos, crea el archivo config/db.local.php
 * (está excluido del repositorio con el .gitignore).
 */
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
}

/* En un servidor (Vercel) los datos llegan por variables de entorno; nunca van en el código. */
foreach (['DB_HOST', 'DB_PORT', 'DB_USER', 'DB_PASS', 'DB_NOMBRE', 'DB_SSL'] as $clave) {
    $valor = getenv($clave);
    if ($valor !== false && $valor !== '' && !defined($clave)) {
        define($clave, $valor);
    }
}

defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_PORT') || define('DB_PORT', '3306');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');
defined('DB_NOMBRE') || define('DB_NOMBRE', 'encuentrame');
defined('DB_SSL') || define('DB_SSL', '');

/* Demo pública: se puede buscar y ver expedientes, pero no crear, editar ni borrar. */
defined('MODO_DEMO') || define('MODO_DEMO', getenv('DEMO_MODE') === '1');
