<?php
require_once 'comunes.php';
session_start();

// Variables para el formulario
$usuario = '';
$error = '';

// Verificar si existe cookie de recordar usuario
if (isset($_COOKIE['Recuerda'])) {
    $usuario = $_COOKIE['Recuerda'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_input = trim($_POST['usuario'] ?? '');
    $password_input = trim($_POST['password'] ?? '');
    $recordar = isset($_POST['recordar']);
    
    // Validar que los campos estén informados
    if (empty($usuario_input) || empty($password_input)) {
        $error = 'Debe completar todos los campos (usuario y password).';
        $usuario = $usuario_input; // Mantener el usuario ingresado
    } else {
        // Validar usuario y password
        if (fValidaAcceso($usuario_input, $password_input)) {
            // Crear la sesión
            $_SESSION['misesion'] = session_id();
            $_SESSION['usuario'] = $usuario_input;
            $_SESSION['inicio'] = date('Y-m-d H:i:s');
            
            // Si marcó recordar usuario, crear cookie
            if ($recordar) {
                setcookie('Recuerda', $usuario_input, time() + (86400 * 30), '/'); // 30 días
            }
            
            header('Location: index.php');
            exit();
        } else {
            $error = 'Usuario o password incorrecto.';
            $usuario = $usuario_input; // Mantener el usuario ingresado
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>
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
        .error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.4);
            padding: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #fca5a5;
            border-radius: 8px;
            position: relative;
            z-index: 1;
        }
        .campo {
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #cbd5f5;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            border: 1px solid rgba(226, 232, 240, 0.2);
            padding: 12px;
            font-size: 14px;
            box-sizing: border-box;
            background: rgba(15, 23, 42, 0.6);
            color: #e2e8f0;
            border-radius: 8px;
            transition: border-color 0.18s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }
        .recordar {
            margin-bottom: 20px;
            font-size: 14px;
            color: #cbd5f5;
            position: relative;
            z-index: 1;
        }
        .recordar input[type="checkbox"] {
            margin-right: 8px;
            cursor: pointer;
        }
        button {
            width: 100%;
            padding: 16px 32px;
            border: none;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            border-radius: 14px;
            box-shadow: 0 18px 38px rgba(34, 197, 94, 0.35);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
            position: relative;
            z-index: 1;
        }
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 44px rgba(34, 197, 94, 0.4);
            filter: brightness(1.05);
        }
        button:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Acceso al Sistema</h1>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="campo">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
            </div>

            <div class="campo">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <label class="recordar">
                <input type="checkbox" id="recordar" name="recordar">
                Recordar usuario
            </label>

            <button type="submit">Validar</button>
        </form>
    </div>
</body>
</html>
