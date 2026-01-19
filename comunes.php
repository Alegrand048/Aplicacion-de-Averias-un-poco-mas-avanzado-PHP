<?php

function fValidaAcceso($usuario, $password) {
    // Leer el archivo usuarios.ini
    $usuarios = parse_ini_file('usuarios.ini', true);
    
    // Verificar si el usuario existe y la contraseña coincide
    if (isset($usuarios[$usuario]) && $usuarios[$usuario]['password'] === $password) {
        return 1;
    }
    
    return 0;
}


function fValidaSesion() {
    // Iniciar sesión si no está iniciada
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verificar si existe la clave 'misesion' en la sesión
    if (isset($_SESSION['misesion']) && !empty($_SESSION['misesion'])) {
        return 1;
    }
    
    return 0;
}
?>
