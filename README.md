# 🏥 CLÍNICA EL BIENESTAR - SISTEMA DE REGISTRO
**Proyecto PHP - Programación**  
**Alumno:** Amanda Pares Fernández  
**Fecha:** 29 de Septiembre, 2025  

## 📋 DESCRIPCIÓN DEL PROYECTO

Este sistema fue desarrollado para la Clínica el Bienestar, una organización sin fines de lucro especializada en traumatología, con el objetivo de optimizar el proceso de registro de pacientes y control de personal administrativo.

## 🛠️ TECNOLOGÍAS UTILIZADAS

### Stack Tecnológico Principal
- **Frontend:** HTML5, CSS3, JavaScript ES6
- **Backend:** PHP 8.x
- **Servidor Web:** Apache HTTP Server 2.4
- **Entorno de Desarrollo:** XAMPP 8.2.x
- **Base de Datos:** MySQL/MariaDB (para expansión futura)
- **Validaciones:** Doble validación (Cliente + Servidor)

### Justificación de XAMPP
XAMPP fue seleccionado como entorno de desarrollo por las siguientes razones académicas y técnicas:

1. **Integración Completa**: Proporciona Apache, PHP, MySQL y phpMyAdmin en una sola instalación
2. **Facilidad de Uso**: Configuración automática sin necesidad de configurar servicios individualmente  
3. **Reproducibilidad**: Garantiza funcionamiento idéntico en diferentes equipos para evaluación académica
4. **Estándares Industriales**: Utiliza tecnologías ampliamente adoptadas en la industria del desarrollo web
5. **Documentación Oficial**: Respaldado por Apache Friends con documentación completa y soporte comunitario

**Referencias Técnicas:**
- Apache Friends. (2023). *XAMPP Documentation*. https://www.apachefriends.org/
- The PHP Group. (2023). *PHP Official Manual*. https://www.php.net/manual/

## 📂 ESTRUCTURA DEL PROYECTO

```
htdocs/
├── inicio.html                    # Página principal
├── formulario_pacientes.html      # Formulario registro pacientes
├── formulario_usuarios.html       # Formulario registro personal
├── registro_pacientes.php         # Procesamiento pacientes
├── registro_usuarios.php          # Procesamiento personal
├── pacientes_traumatologia.txt    # Base de datos pacientes
├── personal_administrativo.txt    # Base de datos personal
├── logs_registro.txt              # Logs de auditoría
└── README.md                      # Este archivo
```

## 🚀 INSTRUCCIONES DE INSTALACIÓN Y USO

### PASO 1: Configurar XAMPP
1. Descargar e instalar XAMPP desde: https://www.apachefriends.org/
2. Iniciar el Panel de Control de XAMPP
3. Activar los servicios **Apache** y **MySQL**

### PASO 2: Instalar el Proyecto
1. Copiar todos los archivos del proyecto directamente a: `C:\xampp\htdocs\`
2. La estructura final debe ser:
   ```
   C:\xampp\htdocs\
   ├── inicio.html
   ├── formulario_pacientes.html
   ├── formulario_usuarios.html
   ├── registro_pacientes.php
   ├── registro_usuarios.php
   ├── README.md
   ├── INSTRUCCIONES_PROFESOR.md
   └── CORREO_ENTREGA.txt
   ```
   **IMPORTANTE:** Los archivos deben estar directamente en `htdocs`, NO en una subcarpeta.

### PASO 3: Ejecutar el Sistema
1. Abrir navegador web
2. Navegar a: `http://localhost/inicio.html`
3. Probar ambos formularios de registro

## 🔧 CARACTERÍSTICAS TÉCNICAS

### Conexión HTML-PHP
```html
<!-- HTML: Formulario envía datos -->
<form action="registro_pacientes.php" method="POST">
    <input name="nombre" type="text">
</form>
```

```php
<?php
// PHP: Recibe y procesa datos
$nombre = $_POST['nombre'];
// Validaciones y procesamiento...
?>
```

### Validaciones Implementadas
- **Cliente (JavaScript):** Validación en tiempo real
- **Servidor (PHP):** Validación robusta y sanitización
- **Duplicados:** Verificación de usuarios/pacientes existentes
- **Seguridad:** Encriptación de contraseñas con password_hash()

## 📊 ARCHIVOS GENERADOS

El sistema genera automáticamente:
- `pacientes_traumatologia.txt` - Registro de pacientes
- `personal_administrativo.txt` - Registro de personal
- `logs_registro.txt` - Auditoría del sistema

## 🧪 CASOS DE PRUEBA

### Registro de Paciente
- **Nombre:** Juan Carlos
- **Apellido:** González López
- **Identificación:** 12.345.678-9
- **Sexo:** Masculino
- **Dirección:** Av. Las Condes 123, Santiago
- **Teléfono:** +56 9 1234 5678
- **Correo:** juan.gonzalez@email.com
- **Motivo:** Dolor en rodilla izquierda tras caída

### Registro de Personal
- **Usuario:** ADMIN01 (máx 10 caracteres, MAYÚSCULAS)
- **Nombre:** María José González
- **Clave:** secretaria123 (mín 8 caracteres, minúsculas)
- **Tipo:** Secretaria
- **Email:** admin01@clinicabienestar.cl

## 🔍 CÓMO FUNCIONA LA INTEGRACIÓN

1. **Usuario llena formulario HTML** → Datos se capturan
2. **Submit del formulario** → Datos se envían via POST
3. **PHP recibe datos** → Validación y procesamiento
4. **Resultado mostrado** → Confirmación o errores
