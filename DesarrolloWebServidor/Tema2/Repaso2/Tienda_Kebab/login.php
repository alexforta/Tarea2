<?php

declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Acceso - Tienda de kebabs</title>
</head>

<body>
    <h1>Tienda de kebabs - Acceso</h1>
    <!-- Crear el formulario POST hacia validar_login.php. -->
    <p>Identifícate para entrar a la aplicación.</p>
    <form method="post" action="validar_login.php">
        <label>Correo <input type="email" name="correo" required></label>
        <label>Contraseña <input type="password" name="clave" required></label>
        <button type="submit">Iniciar sesión</button>
    </form>
</body>

</html>