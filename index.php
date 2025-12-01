<?php
ob_start();

// Iniciar sesión SOLO si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: artesanias/views/login/login.php");
    ob_end_flush();
    exit();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Artesanias</title>
    <?php   include './php/links/links.php'; ?>
  </head>
  <body>
    <?php include './views/header/header.php'; ?>
    <?php include ('./php/redireccion/redireccion.php'); ?>
    <?php include './views/footer/footer.php'; ?>

   </body>
</html>