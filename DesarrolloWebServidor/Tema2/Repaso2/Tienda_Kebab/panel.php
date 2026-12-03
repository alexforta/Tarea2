<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$pedidos = $repo->listarPedidos();

// Leer la cookie kebab_salsa; si falta o no es válida, usar Yogur.
// Leer kebab_favoritos y convertir el JSON en array con json_decode(..., true).
// Si no es un array de IDs válidos, utilizar [].
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Panel - Tienda de kebabs</title></head>
<body>
    <h1>Tienda de kebabs</h1>
    <p>Hola, <?= e((string)$_SESSION['kebab_usuario']['nombre']) ?>.</p>
    <!-- Mostrar aquí la salsa habitual recuperada de la cookie. -->
    <p><a href="nuevo_pedido.php">Nuevo pedido</a> | <a href="preferencias.php">Mis preferencias</a></p>
    <h2>Carta</h2>
    <table border="1">
        <thead><tr><th>ID</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Favorito</th></tr></thead>
        <tbody>
            <!-- Crear con foreach las filas de la carta. En Favorito mostrar Sí/No. -->
        </tbody>
    </table>
    <h2>Pedidos registrados</h2>
    <table border="1">
        <thead><tr><th>ID</th><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Salsa</th></tr></thead>
        <tbody>
            <!-- Crear con foreach las filas de los pedidos. -->
        </tbody>
    </table>
    <!-- Crear formulario POST con botón Cerrar sesión (logout.php). -->
</body>
</html>
