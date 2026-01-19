<?php
require_once 'comunes.php';

// Validar que la sesión está activa
if (fValidaSesion() === 0) {
    header('Location: acceso.php');
    exit();
}

// Obtener datos antes de destruir la sesión
$fecha_inicio = $_SESSION['inicio'] ?? '';
$usuario = $_SESSION['usuario'] ?? 'Usuario';
$fecha_fin = date('Y-m-d H:i:s');

// Destruir la sesión
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Cerrada</title>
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
        .panel {
            background: rgba(15, 23, 42, 0.92);
            border: 1px solid rgba(226, 232, 240, 0.1);
            max-width: 420px;
            width: 100%;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.65);
            border-radius: 14px;
            position: relative;
            overflow: hidden;
        }
        .panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(34, 197, 94, 0.35), transparent 55%);
            opacity: 0.8;
            pointer-events: none;
        }
        h1 {
            margin-top: 0;
            font-size: 32px;
            text-align: center;
            color: #f8fafc;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }
        .mensaje {
            text-align: center;
            margin: 20px 0;
            font-size: 16px;
            color: #22c55e;
            position: relative;
            z-index: 1;
        }
        .detalle {
            text-align: left;
            font-size: 14px;
            border-top: 1px solid rgba(226, 232, 240, 0.2);
            padding-top: 20px;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }
        .detalle p {
            margin: 10px 0;
            color: #cbd5f5;
        }
        .detalle strong {
            color: #e2e8f0;
        }
        .volver {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            border: none;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            text-decoration: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 18px 38px rgba(34, 197, 94, 0.35);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
            position: relative;
            z-index: 1;
        }
        .volver:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 44px rgba(34, 197, 94, 0.4);
            filter: brightness(1.05);
        }
        .volver:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Sesión cerrada</h1>
        <p class="mensaje">La sesión se cerró correctamente.</p>

        <div class="detalle">
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario); ?></p>
            <p><strong>Inicio:</strong> <?php echo htmlspecialchars($fecha_inicio); ?></p>
            <p><strong>Fin:</strong> <?php echo htmlspecialchars($fecha_fin); ?></p>
        </div>

        <div style="text-align: center;">
            <a class="volver" href="acceso.php">Volver al acceso</a>
        </div>
    </div>
</body>
</html>
