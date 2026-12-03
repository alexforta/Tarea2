<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

// Leer salsa y favoritos[] del formulario (si no hay checkbox, usar []).
$salsa = $_POST['salsa'] ?? '';
$favoritos = $_POST['favoritos'] ?? [];
//Convierte los numeros a enteros
$favoritosArray = array_map('intval', $favoritos);
// Validar salsa y cada ID de favorito contra la tabla producto.
// Convertir los favoritos a IDs enteros, sin duplicados.
// Crear las cookies kebab_salsa y kebab_favoritos (esta última con
// json_encode($favoritos)) con caducidad de 7 días, path=/, httponly y samesite=Lax.

//Se guarda como texto plano
setcookie('kebab_salsa', $salsa, [
    'expires' => time() + 7 * 86400,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
//Lo hace con encode para que se guarde como un array
setcookie('kebab_favoritos', json_encode($favoritosArray, JSON_THROW_ON_ERROR), [
    'expires' => time() + 7 * 86400,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
header('Location: panel.php');
exit;
// Redirigir a panel.php.
