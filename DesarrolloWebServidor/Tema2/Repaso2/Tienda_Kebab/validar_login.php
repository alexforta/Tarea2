<?php

declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
// Completar el proceso de inicio de sesión:
// 1. Iniciar sesión y cargar usuarios.php.
session_start();
require_once __DIR__ . '/usuarios.php';
$error = '';
// 2. Leer correo y clave recibidos por POST; rechazar datos que no sean texto.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'] ?? '';
    $clave = $_POST['clave'] ?? '';
    if (!is_string($correo) || !is_string($clave)) {
        $error = 'Datos de acceso incorrectos.';
    } else {
        // 3. Pasar el correo a minúsculas y quitar espacios exteriores.
        $correo = strtolower(trim($correo));
        $cuenta = $usuarios[$correo] ?? null;
        // 4. Comprobar usuario y contraseña con password_verify().
        if ($cuenta !== null && password_verify($clave, $cuenta['password_hash'])) {
            // 6. Si acierta, regenerar el ID y guardar nombre y correo en
            //    $_SESSION['kebab_usuario']; redirigir a panel.php.
            session_regenerate_id(true);
            $_SESSION['kebab_usuario']['correo'] = $correo;
            $_SESSION['kebab_usuario']['nombre'] = $cuenta['nombre'];
            header('Location: panel.php');
            exit();
        } else {
            // 5. Si falla, mostrar «Datos de acceso incorrectos.» y un enlace a login.php.
            //    No se envían errores en la URL.
            $error = 'Datos de acceso incorrectos.';
            echo '<p>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<a href="login.php">Volver al inicio de sesión</a>';
        }
    }
}
