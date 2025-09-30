<?php
/**
 * CLÍNICA EL BIENESTAR - SISTEMA DE REGISTRO DE PACIENTES
 * 
 * Este archivo PHP utiliza un constructor de procesamiento que:
 * 1. Recibe datos del formulario HTML mediante $_POST
 * 2. Valida la información según los requisitos de la clínica
 * 3. Procesa y almacena los datos de pacientes de traumatología
 * 
 * CONEXIÓN E INTEGRACIÓN HTML-PHP:
 * - El formulario HTML (formulario_pacientes.html) envía datos via POST
 * - PHP recibe los datos usando $_POST['campo_name'] donde 'campo_name' 
 *   corresponde al atributo 'name' de cada input del formulario HTML
 * - Esta conexión se establece mediante el atributo 'action' del form HTML
 */

// Constructor de procesamiento principal para pacientes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Constructor de recepción de datos del formulario HTML
    // Cada variable PHP corresponde al 'name' del input HTML
    $nombre = trim($_POST['nombre']);                    // Conecta con name="nombre"
    $apellido = trim($_POST['apellido']);                // Conecta con name="apellido"
    $identificacion = trim($_POST['identificacion']);    // Conecta con name="identificacion"
    $sexo = $_POST['sexo'];                             // Conecta con name="sexo"
    $direccion = trim($_POST['direccion']);             // Conecta con name="direccion"
    $telefono = trim($_POST['telefono']);               // Conecta con name="telefono"
    $correo = trim($_POST['correo']);                   // Conecta con name="correo"
    $motivo_consulta = trim($_POST['motivo_consulta']); // Conecta con name="motivo_consulta"
    
    // Constructor de validaciones específicas para la Clínica el Bienestar
    $errores = [];
    
    // Validación del nombre (solo letras y espacios)
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $nombre)) {
        $errores[] = "El nombre solo puede contener letras";
    }
    
    // Validación del apellido
    if (empty($apellido)) {
        $errores[] = "El apellido es obligatorio";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $apellido)) {
        $errores[] = "El apellido solo puede contener letras";
    }
    
    // Validación de identificación (RUT chileno o CI)
    if (empty($identificacion)) {
        $errores[] = "La identificación es obligatoria";
    } elseif (!preg_match("/^[0-9]{1,2}\.[0-9]{3}\.[0-9]{3}-[0-9kK]{1}$/", $identificacion)) {
        $errores[] = "Formato de identificación inválido (use: 12.345.678-9)";
    }
    
    // Validación del sexo
    if (empty($sexo) || !in_array($sexo, ['masculino', 'femenino'])) {
        $errores[] = "Debe seleccionar un sexo válido";
    }
    
    // Validación de dirección
    if (empty($direccion)) {
        $errores[] = "La dirección es obligatoria";
    } elseif (strlen($direccion) < 10) {
        $errores[] = "La dirección debe ser más específica (mínimo 10 caracteres)";
    }
    
    // Validación de teléfono chileno
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio";
    } elseif (!preg_match("/^\+56\s[0-9]\s[0-9]{4}\s[0-9]{4}$/", $telefono)) {
        $errores[] = "Formato de teléfono inválido (use: +56 9 1234 5678)";
    }
    
    // Validación de correo electrónico
    if (empty($correo)) {
        $errores[] = "El correo es obligatorio";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Formato de correo inválido";
    }
    
    // Validación del motivo de consulta (específico para traumatología)
    if (empty($motivo_consulta)) {
        $errores[] = "El motivo de consulta es obligatorio";
    } elseif (strlen($motivo_consulta) < 20) {
        $errores[] = "Por favor, describa más detalladamente el motivo de consulta (mínimo 20 caracteres)";
    }
    
    // Constructor de verificación de duplicados
    $archivo_pacientes = 'pacientes_traumatologia.txt';
    if (file_exists($archivo_pacientes)) {
        $contenido = file_get_contents($archivo_pacientes);
        if (strpos($contenido, $identificacion) !== false) {
            $errores[] = "Ya existe un paciente registrado con esta identificación";
        }
        if (strpos($contenido, $correo) !== false) {
            $errores[] = "Ya existe un paciente registrado con este correo";
        }
    }
    
    // Constructor de procesamiento y almacenamiento
    if (empty($errores)) {
        
        // Constructor de datos del paciente para la Clínica el Bienestar
        $datos_paciente = [
            'id_registro' => uniqid('PAC_'),           // ID único del paciente
            'nombre' => $nombre,
            'apellido' => $apellido,
            'identificacion' => $identificacion,
            'sexo' => $sexo,
            'direccion' => $direccion,
            'telefono' => $telefono,
            'correo' => $correo,
            'motivo_consulta' => $motivo_consulta,
            'area' => 'Traumatología',                 // Área específica de la clínica
            'fecha_registro' => date('Y-m-d H:i:s'),   // Timestamp del registro
            'estado' => 'Activo'                       // Estado del paciente
        ];
        
        // Constructor de almacenamiento de datos
        // En producción, aquí se conectaría a una base de datos MySQL
        $linea_datos = implode('|', $datos_paciente) . "\n";
        
        // Guardar en archivo de texto (simulando base de datos)
        if (file_put_contents($archivo_pacientes, $linea_datos, FILE_APPEND | LOCK_EX)) {
            $mensaje_exito = "¡Paciente registrado exitosamente en el área de Traumatología!";
            $paciente_registrado = $datos_paciente;
        } else {
            $errores[] = "Error al guardar los datos. Contacte al administrador.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del Registro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .exito {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Resultado del Registro de Paciente</h2>
        
        <?php if (isset($mensaje_exito)): ?>
            <div class="exito">
                <strong><?php echo $mensaje_exito; ?></strong>
                <br><br>
                <strong>Datos registrados:</strong><br>
                Nombre: <?php echo htmlspecialchars($nombre); ?><br>
                RUT: <?php echo htmlspecialchars($rut); ?><br>
                Email: <?php echo htmlspecialchars($email); ?><br>
                Teléfono: <?php echo htmlspecialchars($telefono); ?><br>
                Fecha de nacimiento: <?php echo htmlspecialchars($fecha_nacimiento); ?><br>
                Género: <?php echo htmlspecialchars($genero); ?><br>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errores)): ?>
            <div class="error">
                <strong>Errores encontrados:</strong><br>
                <?php foreach ($errores as $error): ?>
                    • <?php echo $error; ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <a href="formulario_pacientes.html" class="btn">Registrar Otro Paciente</a>
        <a href="formulario_usuarios.html" class="btn">Registrar Usuario</a>
    </div>
</body>
</html>
