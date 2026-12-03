<?php

declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
// Leer kebab_salsa si existe, validarla y usar Yogur como valor por defecto.
$kebabSalsa = $_COOKIE['kebab_salsa'] ?? 'Yogur';

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Nuevo pedido</title>
</head>

<body>
    <h1>Registrar pedido</h1>
    <!-- Crear formulario POST hacia guardar_pedido.php con:
         cliente (text), producto_id (select con $productos),
         cantidad (number 1..5) y salsa (select con $salsas).
         Si hay cookie válida, dejar seleccionada su salsa. -->
    <form action="guardar_pedido.php" method="post">
        <label>Cliente <input name="cliente" maxlength="24" required></label>
        <!-- Elegir desplegable y guardar id-->
        <label>Producto <select name="producto_id">
                <?php foreach ($productos as $producto): ?>
                    <option value="<?= $producto['id'] ?>"><?= $producto['nombre'] ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>Cantidad <input name="cantidad" type="number" min="1" max="5" required></label>
        <!-- Elegir desplegable y poner por defecto el favorito guardado -->
        <label>Salsa <select name="salsa">
                <?php foreach ($salsas as $salsa): ?>
                    <option
                        <?php if ($salsa === $kebabSalsa): ?>
                        selected
                        <?php endif; ?>>
                        <?= $salsa ?></option>
                <?php endforeach; ?>
            </select></label>
        <button type="submit">Guardar pedido</button>
    </form>

    <p><a href="panel.php">Volver al panel</a></p>
</body>

</html>