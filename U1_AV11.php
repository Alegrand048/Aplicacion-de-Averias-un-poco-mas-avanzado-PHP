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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Avería Técnica</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(160deg, #0f172a 0%, #1e293b 45%, #0f172a 100%);
      margin: 0;
      padding: 0;
      color: #e2e8f0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .contenedor {
      background: rgba(15, 23, 42, 0.92);
      border: 1px solid rgba(226, 232, 240, 0.1);
      max-width: 750px;
      width: 100%;
      padding: 40px;
      box-shadow: 0 20px 40px rgba(15, 23, 42, 0.65);
      border-radius: 14px;
      position: relative;
      overflow: hidden;
    }
    .contenedor::before {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at top right, rgba(34, 197, 94, 0.35), transparent 55%);
      opacity: 0.8;
      pointer-events: none;
    }
    h2 {
      text-align: center;
      color: #f8fafc;
      margin-top: 0;
      margin-bottom: 30px;
      font-size: 32px;
      letter-spacing: 1px;
      position: relative;
      z-index: 1;
    }
    .bloque {
      margin-bottom: 30px;
      position: relative;
      z-index: 1;
    }
    .bloque h3 {
      color: #cbd5f5;
      margin-bottom: 15px;
      font-size: 20px;
    }
    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 8px;
      color: #cbd5f5;
      font-size: 14px;
    }
    input, select, textarea {
      width: 100%;
      padding: 12px;
      margin-top: 6px;
      border: 1px solid rgba(226, 232, 240, 0.2);
      border-radius: 8px;
      box-sizing: border-box;
      background: rgba(15, 23, 42, 0.6);
      color: #e2e8f0;
      font-size: 14px;
      transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    textarea {
      resize: vertical;
    }
    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #22c55e;
      box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
    }
    .boton {
      text-align: center;
      margin-top: 30px;
      position: relative;
      z-index: 1;
    }
    button {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      color: white;
      padding: 16px 32px;
      font-size: 18px;
      font-weight: 600;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      box-shadow: 0 18px 38px rgba(34, 197, 94, 0.35);
      transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
      margin: 0 10px;
    }
    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 24px 44px rgba(34, 197, 94, 0.4);
      filter: brightness(1.05);
    }
    button:active {
      transform: translateY(0);
    }
    button.btn-volver {
      background: linear-gradient(135deg, #22c55e, #16a34a);
    }
  </style>
</head>
<body>
  <section class="contenedor">
    <h2>Formulario de Avería Técnica</h2>
    <form action="u1_av1.php" method="post" novalidate>
      
      <!-- Datos del Usuario -->
      <div class="bloque">
        <h3>Datos del Usuario</h3>
        <label>Nombre Completo:</label>
        <input type="text" name="usuario" required>

        <label>Correo Electrónico:</label>
        <input type="email" name="email" required>

        <label>Número de Teléfono:</label>
        <input type="tel" name="telefono">
      </div>

      <!-- Información del Equipo -->
      <div class="bloque">
        <h3>Información del Equipo</h3>
        <label>Dispositivo:</label>
        <select name="dispositivo" required>
          <option value="">-- Elige el dispositivo --</option>
          <option value="portatil">Portátil</option>
          <option value="sobremesa">Sobremesa</option>
          <option value="movil">Móvil</option>
          <option value="tablet">Tablet</option>
          <option value="impresora">Impresora</option>
          <option value="otro">Otro</option>
        </select>

        <label>Marca / Modelo:</label>
        <input type="text" name="modelo" placeholder="Ej: HP EliteBook 840 G7" required>

        <label>Identificador del Equipo:</label>
        <input type="text" name="identificador">
      </div>

      <!-- Detalles del Problema -->
      <div class="bloque">
        <h3>Detalles del Problema</h3>
        <label>Prioridad:</label>
        <select name="prioridad" required>
          <option value="">-- Elige la prioridad --</option>
          <option value="Baja">Baja</option>
          <option value="Media">Media</option>
          <option value="Alta">Alta</option>
        </select>

        <label>Título del Incidente:</label>
        <input type="text" name="titulo" placeholder="Ej: Fallo en el encendido" required>

        <label>Descripción del Problema:</label>
        <textarea name="detalle" rows="5" placeholder="Explica cuándo empezó el fallo, qué ocurre y qué has intentado para solucionarlo." required></textarea>
      </div>

      <div class="boton">
        <button type="submit" name="enviar">Registrar Incidencia</button>
        <button type="button" class="btn-volver" onclick="window.location.href='index.php'">Volver al Menú Principal</button>
      </div>

    </form>
  </section>
</body>
</html>
