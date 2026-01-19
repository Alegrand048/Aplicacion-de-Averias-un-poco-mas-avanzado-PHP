<?php

set_error_handler("ManejadorErrores");
set_exception_handler("ManejadorExcepciones");

function RegistrarError($mensaje, $tipo = "ERROR") {
    $fecha = date("Y-m-d H:i:s");
    $log = "[$fecha] [$tipo] $mensaje" . PHP_EOL;
    
    try {
        error_log($log, 3, "errores.log");
    } catch (Exception $e) {
        error_log("No se pudo escribir en errores.log: " . $e->getMessage());
    }
}

function ManejadorErrores($errno, $errstr, $errfile, $errline) {
    $mensaje = "Error [$errno]: $errstr en $errfile línea $errline";
    RegistrarError($mensaje, "ERROR_PHP");
    return false;
}

function ManejadorExcepciones($exception) {
    $mensaje = "Excepción no capturada: " . $exception->getMessage() . 
               " en " . $exception->getFile() . 
               " línea " . $exception->getLine();
    RegistrarError($mensaje, "EXCEPCION");
}

function ValidarDatosForm($datos) {
    $errores = [];
    
    if (empty($datos['Usuario']) || strlen(trim($datos['Usuario'])) < 3) {
        $errores[] = "El nombre de usuario debe tener al menos 3 caracteres";
    }
    
    if (empty($datos['Email']) || !filter_var($datos['Email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido";
    }
    
    if (!empty($datos['Telefono']) && !preg_match('/^[0-9]{8,15}$/', $datos['Telefono'])) {
        $errores[] = "El número de teléfono debe contener entre 8 y 15 dígitos";
    }
    
    $dispositivos_validos = ['portatil', 'sobremesa', 'movil', 'tablet', 'impresora', 'otro'];
    if (empty($datos['Dispositivo']) || !in_array($datos['Dispositivo'], $dispositivos_validos)) {
        $errores[] = "Debe seleccionar un tipo de dispositivo válido";
    }
    
    if (empty($datos['Modelo']) || strlen(trim($datos['Modelo'])) < 2) {
        $errores[] = "El modelo del dispositivo es obligatorio";
    }
    
    $prioridades_validas = ['Baja', 'Media', 'Alta'];
    if (empty($datos['Prioridad']) || !in_array($datos['Prioridad'], $prioridades_validas)) {
        $errores[] = "Debe seleccionar una prioridad válida";
    }
    
    if (empty($datos['Detalle del Problema']) || strlen(trim($datos['Detalle del Problema'])) < 10) {
        $errores[] = "La descripción del problema debe tener al menos 10 caracteres";
    }
    
    if (!empty($errores)) {
        $mensaje_error = implode("; ", $errores);
        RegistrarError($mensaje_error, "VALIDACION");
        throw new Exception($mensaje_error);
    }
    
    return true;
}

function AbrirFichero($nombre_archivo, $modo = "a") {
    try {
        $archivo = @fopen($nombre_archivo, $modo);
        
        if ($archivo === false) {
            throw new Exception("No se pudo abrir el archivo '$nombre_archivo'");
        }
        
        return $archivo;
    } catch (Exception $e) {
        RegistrarError("Error al abrir fichero: " . $e->getMessage(), "FICHERO");
        throw $e;
    }
}

function GuardarIncidencia($datos_incidencia, $nombre_archivo = "averias.txt") {
    $archivo = null;
    
    try {
        ValidarDatosForm($datos_incidencia);
        
        $archivo = AbrirFichero($nombre_archivo);
        
        foreach ($datos_incidencia as $key => $value) {
            $resultado = fwrite($archivo, "$key: $value\n");
            if ($resultado === false) {
                throw new Exception("Error al escribir en el archivo");
            }
        }
        
        fwrite($archivo, "FIN_DE_REGISTRO\n");
        
        return true;
        
    } catch (Exception $e) {
        RegistrarError("Error al guardar incidencia: " . $e->getMessage(), "GUARDADO");
        throw $e;
    } finally {
        if ($archivo !== null) {
            fclose($archivo);
        }
    }
}

function MostrarDatosForm($datos_incidencia) {
    echo "<table class='tabla-datos'>";
    echo "<tr><th>Campo</th><th>Datos rellenados por el usuario</th></tr>";
    
    foreach ($datos_incidencia as $key => $value) {
        $key_html = htmlspecialchars($key);
        $value_html = htmlspecialchars($value);
        echo "<tr><td>$key_html</td><td>$value_html</td></tr>";
    }
    
    echo "</table>";
}

function AbrirFicheroListado($nombre_archivo) {
    try {
        if (!file_exists($nombre_archivo)) {
            throw new Exception("El archivo '$nombre_archivo' no existe");
        }
        
        $contenido = @file($nombre_archivo);
        
        if ($contenido === false) {
            throw new Exception("Error al leer el archivo '$nombre_archivo'");
        }
        
        return $contenido;
        
    } catch (Exception $e) {
        RegistrarError("Error al abrir fichero listado: " . $e->getMessage(), "LISTADO");
        throw $e;
    }
}

function MostrarDatosListado($contenido) {
    try {
        if (empty($contenido)) {
            echo "<div class='mensaje'>No hay averías registradas.</div>";
            return;
        }
        
        echo "<table class='tabla-datos'>";
        echo "<tr><th>Campo</th><th>Valor</th></tr>";
        
        foreach ($contenido as $linea) {
            $linea = trim($linea);
            
            if ($linea === "FIN_DE_REGISTRO") {
                echo "<tr><td colspan='2'>FIN DE REGISTRO</td></tr>";
            } elseif (!empty($linea)) {
                $partes = explode(":", $linea, 2);
                if (count($partes) === 2) {
                    $campo = htmlspecialchars(trim($partes[0]));
                    $valor = htmlspecialchars(trim($partes[1]));
                    echo "<tr><td>$campo</td><td>$valor</td></tr>";
                }
            }
        }
        
        echo "</table>";
        
    } catch (Exception $e) {
        RegistrarError("Error al mostrar datos listado: " . $e->getMessage(), "MOSTRAR");
        throw $e;
    }
}

function MostrarBotonVolver() {
    echo "<div class='boton-volver'>
            <a href='index.php'>Volver al Menú Principal</a>
          </div>";
}
?>