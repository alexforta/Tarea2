<?php
declare(strict_types=1);
require_once __DIR__ . '/rutas.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit;
}
// TODO: validar acción/código, leer y normalizar cookie, añadir/quitar.
$rutasFavoritas = json_decode($_COOKIE['rutas_favoritas'] ?? '[]', true);

$accion = $_POST['accion'] ?? '';
$codigo = $_POST['codigo'] ?? '';

$codigosRutas =[];
/**
 * Comprueba que el codigo no este en rutasFavoritas.
 * Si no esta guarda todos los codigos y añade ese codigo
 */
if ($accion === 'aniadir') {
    if (count($rutasFavoritas) < 3) {
        if (!in_array($codigo, $rutasFavoritas)) {
            $codigosRutas = $rutasFavoritas;
            $codigosRutas[] = $codigo; 
        }
    }else{
        http_response_code(400);
        exit('No se pueden añadir mas de 3 rutas');
    }
    
}else{
    /**
     * Copia a $codigosRutas todas las favoritas excepto la que se quiere quitar.
     */
    foreach ($rutasFavoritas as $id => $valor) {
        if ($valor !== $codigo) {
            $codigosRutas[] = $valor;
        }
    }
}

setcookie('rutas_favoritas', json_encode($codigosRutas, JSON_THROW_ON_ERROR), [
    'expires' => time() + 7 * 86400,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
header('Location: index.php');
exit;

// TODO: guardar la cookie de 30 días y redirigir.
