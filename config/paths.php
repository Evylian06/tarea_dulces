<?php
// Configuracion de rutas de la aplicacion.
if (!defined('BASE_URL')) {
    define('BASE_URL', '/evyanFitness/');
}

if (!defined('ASSETS_URL')) {
    define('ASSETS_URL', BASE_URL . 'assets/');
}

if (!defined('VIEWS_URL')) {
    define('VIEWS_URL', BASE_URL . 'views/');
}

if (!defined('CONTROLLERS_URL')) {
    define('CONTROLLERS_URL', BASE_URL . 'controllers/');
}

function app_url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function asset_url($path = '') {
    $clean_path = ltrim($path, '/');
    $file_path = __DIR__ . '/../assets/' . $clean_path;
    $version = file_exists($file_path) ? '?v=' . filemtime($file_path) : '';

    return ASSETS_URL . $clean_path . $version;
}

function redirect_to($path = '') {
    header('Location: ' . app_url($path));
    exit();
}
?>
