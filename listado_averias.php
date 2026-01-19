<?php
require_once 'comunes.php';

// Validar que la sesión está activa
if (fValidaSesion() === 0) {
    header('Location: acceso.php');
    exit();
}

$usuario = $_SESSION['usuario'] ?? 'Usuario';
require_once 'ModAverias.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Listado de Averías</title>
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
			max-width: 900px;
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
		.tabla-datos {
			width: 100%;
			border-collapse: collapse;
			margin: 20px 0;
			position: relative;
			z-index: 1;
			background: rgba(15, 23, 42, 0.6);
			border-radius: 8px;
			overflow: hidden;
		}
		.tabla-datos th, .tabla-datos td {
			border: 1px solid rgba(226, 232, 240, 0.2);
			padding: 12px;
			text-align: left;
		}
		.tabla-datos th {
			background: linear-gradient(135deg, #22c55e, #16a34a);
			color: white;
			font-weight: 600;
		}
		.tabla-datos td {
			background: rgba(15, 23, 42, 0.6);
			color: #cbd5f5;
		}
		.tabla-datos tr:nth-child(even) td {
			background: rgba(15, 23, 42, 0.8);
		}
		.tabla-datos tr td[colspan] {
			background: rgba(34, 197, 94, 0.2);
			color: #22c55e;
			text-align: center;
			font-weight: bold;
			border-color: rgba(34, 197, 94, 0.4);
		}
		.mensaje {
			text-align: center;
			font-size: 18px;
			margin-bottom: 20px;
			color: #22c55e;
			background: rgba(34, 197, 94, 0.2);
			padding: 15px;
			border-radius: 8px;
			border: 1px solid rgba(34, 197, 94, 0.4);
			position: relative;
			z-index: 1;
		}
		.error {
			text-align: center;
			color: #fca5a5;
			background: rgba(239, 68, 68, 0.2);
			font-size: 16px;
			margin-bottom: 15px;
			padding: 15px;
			border-radius: 8px;
			border: 1px solid rgba(239, 68, 68, 0.4);
			position: relative;
			z-index: 1;
		}
		.boton-volver {
			text-align: center;
			margin-top: 30px;
			position: relative;
			z-index: 1;
		}
		.boton-volver a {
			display: inline-block;
			padding: 12px 24px;
			background: linear-gradient(135deg, #22c55e, #16a34a);
			color: white;
			text-decoration: none;
			border-radius: 14px;
			font-size: 16px;
			font-weight: 600;
			box-shadow: 0 18px 38px rgba(34, 197, 94, 0.35);
			transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
		}
		.boton-volver a:hover {
			transform: translateY(-3px);
			box-shadow: 0 24px 44px rgba(34, 197, 94, 0.4);
			filter: brightness(1.05);
		}
		.boton-volver a:active {
			transform: translateY(0);
		}
	</style>
</head>
<body>
	<div class="contenedor">
		<h2>Listado de Averías</h2>

	<?php
	try {
		$archivo = 'averias.txt';

		$contenido = AbrirFicheroListado($archivo);

		MostrarDatosListado($contenido);
	} catch (Exception $e) {
		echo "<div class='error'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
		echo "<div class='error'>No se pueden mostrar las averías en este momento.</div>";
	}

	MostrarBotonVolver();
	?>
	</div>
</body>
</html>


