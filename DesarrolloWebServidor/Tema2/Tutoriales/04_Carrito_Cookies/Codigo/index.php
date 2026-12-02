<?php
require_once __DIR__ . '/productos.php';

function h($valor)
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$carrito = json_decode($_COOKIE['carrito_demo'] ?? '{}', true);

$total = 0;

foreach ($productos as $id => $producto) {
    $cantidad = $carrito[$id] ?? 0;
    $total += $cantidad * $producto->getPrecio();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Carrito con cookies</title>
</head>
<body>
    <h1>Carrito con cookies</h1>

    <form action="guardar.php" method="post">
        <?php foreach ($productos as $id => $producto): ?>
            <?php $cantidad = $carrito[$id] ?? 0; ?>

            <label>
                <?= h($producto->getNombre()) ?>
                (<?= number_format($producto->getPrecio(), 2, ',', '.') ?> €)

                <input
                    type="number"
                    name="cantidad[<?= h($id) ?>]"
                    min="0"
                    max="20"
                    value="<?= $cantidad ?>"
                >
            </label>
            <br>
        <?php endforeach; ?>

        <button type="submit">Guardar cantidades</button>
    </form>

    <p>Total: <?= number_format($total, 2, ',', '.') ?> €</p>

    <form action="borrar.php" method="post">
        <button type="submit">Vaciar carrito</button>
    </form>
</body>
</html>