<?php
/**
 * Vercel: punto de entrada de las páginas PHP de la raíz.
 * Vercel solo ejecuta PHP dentro de api/, así que vercel.json manda aquí /, /personas.php, etc.
 * Las demás rutas de api/ (red, web, dni, ruc) siguen siendo funciones propias.
 * En XAMPP este archivo no se usa.
 */
$paginas = ['index', 'personas', 'persona_form', 'acciones'];
$pagina = $_GET['__pagina'] ?? 'index';
unset($_GET['__pagina']);

if (!in_array($pagina, $paginas, true)) {
    http_response_code(404);
    exit('Página no encontrada');
}

chdir(__DIR__ . '/..');
require __DIR__ . '/../' . $pagina . '.php';
