<?php
require_once 'comunes.php';

// Validar que la sesión está activa
if (fValidaSesion() === 0) {
    header('Location: acceso.php');
    exit();
}

$usuario = $_SESSION['usuario'] ?? 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio - Soporte Técnico</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <header>
    <img src="Logo.png" alt="Logo de la empresa">
    <h1>Soporte Técnico Express</h1>
  </header>

  <main>
    <section class="destacado">
      <p>“Soluciones rápidas para tus problemas tecnológicos”</p>
    </section>

    <section class="botones">
      <a href="U1_AV11.php" class="boton">Informar Avería</a>
      <a href="listado_averias.php" class="boton">Ver Averías Registradas</a>
      <a href="salir.php" class="boton">Cerrar Sesión</a>
    </section>
  </main>

  <footer>
    <p>Contacto: soluciones@gmail.com</p>
  </footer>
</body>
</html>