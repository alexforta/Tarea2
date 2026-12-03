<?php

declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
// Leer las dos cookies y aplicar los valores por defecto.
// Convertir la cookie de favoritos mediante json_decode(..., true).
$kebabSalsa = $_COOKIE['kebab_salsa'] ?? 'Yogur';
$kebabFavoritos = json_decode($_COOKIE['kebab_favoritos'] ?? '[]', true);
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Mis preferencias</title>
</head>

<body>
    <h1>Mis preferencias</h1>
    <!-- Crear formulario POST a guardar_preferencias.php.
         Salsa habitual: select name="salsa" con $salsas.
         Favoritos: una casilla por producto, name="favoritos[]" y value=id.
         Recuperar selecciones previas con las cookies. -->
    <form action="guardar_preferencias.php" method="post">
        <!-- Desplegable -->
        <label>Salsa habitual <select name="salsa">
                <?php foreach ($salsas as $salsa): ?>
                    <option value="<?= $salsa ?>"><?= $salsa ?></option>
                <?php endforeach; ?>
            </select></label>
            <br>
            <p>Favoritos</p>
            <!-- checkbock -->
            <?php foreach ($productos as $id => $producto): ?>
                <p><label><input type="checkbox" name="favoritos[]" value="<?= (int)$producto['id'] ?>" <?= in_array((int)$producto['id'], $kebabFavoritos, true) ? 'checked' : '' ?>><?= e((string)$producto['nombre']) ?></label></p>
                <br>
                <?php endforeach; ?>
                <button type="submit">Guardar pedido</button>
            </form>
    <p><a href="panel.php">Volver al panel</a></p>
</body>

</html>