<?php
/**
 * CLÍNICA EL BIENESTAR - SISTEMA DE REGISTRO DE PERSONAL ADMINISTRATIVO
 * 
 * Este constructor PHP procesa el registro de personal administrativo con
 * validaciones específicas según los requisitos de la clínica:
 * - Usuario: máximo 10 caracteres, solo MAYÚSCULAS
 * - Clave: mínimo 8 caracteres, solo minúsculas
 * 
 * CONEXIÓN E INTEGRACIÓN HTML-PHP:
 * El constructor de integración funciona así:
 * 1. HTML: <input name="usuario"> → PHP: $_POST['usuario']
 * 2. HTML: <form action="registro_usuarios.php"> → PHP: procesa en este archivo
 * 3. HTML: method="POST" → PHP: $_SERVER["REQUEST_METHOD"] == "POST"
 * 4. JavaScript valida en cliente, PHP valida en servidor (doble validación)
 */

// Constructor principal de procesamiento de personal administrativo
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Constructor de recepción de datos desde el formulario HTML
    // La conexión se establece: HTML name="campo" ↔ PHP $_POST['campo']
    $usuario = trim($_POST['usuario']);                    // Conecta con name="usuario"
    $nombre_completo = trim($_POST['nombre_completo']);    // Conecta con name="nombre_completo"
    $clave = $_POST['clave'];                             // Conecta con name="clave"
    $confirmar_clave = $_POST['confirmar_clave'];         // Conecta con name="confirmar_clave"
    $tipo_personal = $_POST['tipo_personal'];             // Conecta con name="tipo_personal"
    $email = trim($_POST['email']);                       // Conecta con name="email"
    
    // Constructor de validaciones específicas de la Clínica el Bienestar
    $errores = [];
    
    // VALIDACIÓN DEL USUARIO (Requisito: máx 10 caracteres, solo MAYÚSCULAS)
    if (empty($usuario)) {
        $errores[] = "El nombre de usuario es obligatorio";
    } elseif (strlen($usuario) > 10) {
        $errores[] = "El usuario no puede tener más de 10 caracteres";
    } elseif ($usuario !== strtoupper($usuario)) {
        $errores[] = "El usuario debe estar completamente en MAYÚSCULAS";
    } elseif (!preg_match("/^[A-Z0-9]+$/", $usuario)) {
        $errores[] = "El usuario solo puede contener letras mayúsculas y números";
    }
    
    // Validación del nombre completo
    if (empty($nombre_completo)) {
        $errores[] = "El nombre completo es obligatorio";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $nombre_completo)) {
        $errores[] = "El nombre solo puede contener letras y espacios";
    }
    
    // VALIDACIÓN DE LA CLAVE (Requisito: mín 8 caracteres, solo minúsculas)
    if (empty($clave)) {
        $errores[] = "La clave es obligatoria";
    } elseif (strlen($clave) < 8) {
        $errores[] = "La clave debe tener al menos 8 caracteres";
    } elseif ($clave !== strtolower($clave)) {
        $errores[] = "La clave debe estar completamente en minúsculas";
    } elseif (!preg_match("/^[a-z0-9]+$/", $clave)) {
        $errores[] = "La clave solo puede contener letras minúsculas y números";
    }
    
    // Validación de confirmación de clave
    if ($clave !== $confirmar_clave) {
        $errores[] = "Las claves no coinciden";
    }
    
    // Validación del tipo de personal (solo personal autorizado)
    $tipos_permitidos = ['secretaria', 'administrativo', 'recepcionista'];
    if (empty($tipo_personal)) {
        $errores[] = "Debe seleccionar un tipo de personal";
    } elseif (!in_array($tipo_personal, $tipos_permitidos)) {
        $errores[] = "Tipo de personal no autorizado";
    }
    
    // Validación del email institucional
    if (empty($email)) {
        $errores[] = "El email institucional es obligatorio";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Formato de email inválido";
    } elseif (!strpos($email, '@clinicabienestar.cl')) {
        $errores[] = "Debe usar el email institucional (@clinicabienestar.cl)";
    }
    
    // Constructor de verificación de usuarios existentes
    $archivo_personal = 'personal_administrativo.txt';
    if (file_exists($archivo_personal)) {
        $contenido = file_get_contents($archivo_personal);
        
        // Verificar usuario duplicado
        if (strpos($contenido, $usuario . '|') !== false) {
            $errores[] = "El nombre de usuario '$usuario' ya existe";
        }
        
        // Verificar email duplicado
        if (strpos($contenido, $email . '|') !== false) {
            $errores[] = "El email '$email' ya está registrado";
        }
    }
    
    // Constructor de procesamiento y registro exitoso
    if (empty($errores)) {
        
        // Encriptación de la clave para seguridad
        $clave_encriptada = password_hash($clave, PASSWORD_DEFAULT);
        
        // Constructor de datos del personal administrativo
        $datos_personal = [
            'id_personal' => uniqid('ADMIN_'),         // ID único del personal
            'usuario' => $usuario,                     // Usuario en mayúsculas
            'nombre_completo' => $nombre_completo,
            'clave_hash' => $clave_encriptada,         // Clave encriptada por seguridad
            'tipo_personal' => $tipo_personal,
            'email' => $email,
            'fecha_registro' => date('Y-m-d H:i:s'),   // Timestamp del registro
            'estado' => 'Activo',                      // Estado del personal
            'ultimo_acceso' => 'Nunca'                 // Control de accesos
        ];
        
        // Constructor de almacenamiento de datos
        // En producción real, aquí se conectaría a MySQL
        $linea_datos = implode('|', $datos_personal) . "\n";
        
        // Guardar en archivo (simulando base de datos)
        if (file_put_contents($archivo_personal, $linea_datos, FILE_APPEND | LOCK_EX)) {
            $mensaje_exito = "¡Personal administrativo registrado exitosamente!";
            $personal_registrado = $datos_personal;
            
            // Log de registro para auditoría
            $log_entry = date('Y-m-d H:i:s') . " - Nuevo personal registrado: $usuario ($tipo_personal)\n";
            file_put_contents('logs_registro.txt', $log_entry, FILE_APPEND | LOCK_EX);
            
        } else {
            $errores[] = "Error al guardar los datos. Contacte al administrador del sistema.";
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
        <h2>Resultado del Registro de Usuario</h2>
        
        <?php if (isset($mensaje_exito)): ?>
            <div class="exito">
                <strong><?php echo $mensaje_exito; ?></strong>
                <br><br>
                <strong>Datos registrados:</strong><br>
                Usuario: <?php echo htmlspecialchars($usuario); ?><br>
                Nombre: <?php echo htmlspecialchars($nombre_completo); ?><br>
                Email: <?php echo htmlspecialchars($email); ?><br>
                Tipo: <?php echo htmlspecialchars($tipo_personal); ?><br>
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
        
        <a href="formulario_usuarios.html" class="btn">Registrar Otro Usuario</a>
        <a href="formulario_pacientes.html" class="btn">Registrar Paciente</a>
    </div>
</body>
</html>
