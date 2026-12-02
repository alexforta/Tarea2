<?php

declare(strict_types=1);
require_once __DIR__ . '/rutas.php';
function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
// TODO: leer y normalizar la lista JSON de la cookie.
$rutasFavoritas = json_decode($_COOKIE['rutas_favoritas'] ?? '[]', true);
// TODO: calcular el total con kilómetros del catálogo.
$total = 0;
foreach ($rutasFavoritas as $codigo) {
    $total += $rutas[$codigo]['km'];
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Rutas favoritas</title>
</head>

<body>
    <h1>Rutas favoritas</h1>
    <!-- TODO: catálogo con formularios POST para añadir/quitar -->
    <?php foreach ($rutas as $id => $ruta): ?>
        <form action="accion.php" method="post">
            <?= h($ruta['nombre']) ?>

            <input type="hidden" name="codigo" value="<?= $id ?>">

            <?php if (in_array($id, $rutasFavoritas, true)): ?>
                <form method="post">
                    <input type="hidden" name="accion" value="quitar">
                    <button type="submit">quitar</button>
                </form>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="accion" value="aniadir">
                    <button type="submit">añadir</button>
                </form>
            <?php endif; ?>

            <br>
        <?php endforeach; ?>
        </form>
        <h1>Favoritas</h1>
        <?php if (count($rutasFavoritas) > 0): ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>KM</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rutasFavoritas as $codigo): ?>
                        <tr>
                            <td><?= h((string)$rutas[$codigo]['nombre']) ?></td>
                            <td><?= (int)$rutas[$codigo]['km'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td>Total</td>
                        <td><?= $total ?></td>
                    </tr>
                </tbody>
            </table>

            <form action="vaciar.php" method="post">
                    <input type="hidden" name="accion" value="vaciar">
                    <button type="submit">Vaciar favoritos</button>
                </form>
        <?php else: ?>
            <p>No tienes rutas favoritas</p>
        <?php endif; ?>
        <!-- TODO: favoritas, total, aviso de límite y formulario de vaciado -->
</body>

</html>