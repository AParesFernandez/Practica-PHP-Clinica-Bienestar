# 📋 INSTRUCCIONES

### CONFIGURACIÓN RÁPIDA DE XAMPP

#### PASO 1: Instalar XAMPP
1. Descargar XAMPP desde: https://www.apachefriends.org/download.html
2. Instalar en la ruta por defecto: `C:\xampp\`
3. Ejecutar como administrador si es necesario

#### PASO 2: Iniciar Servicios
1. Abrir **XAMPP Control Panel**
2. Hacer clic en **"Start"** en Apache
3. Hacer clic en **"Start"** en MySQL (opcional, para futura expansión)
4. Verificar que Apache muestre "Running" en verde

#### PASO 3: Colocar Archivos del Proyecto
1. Copiar TODOS los archivos del proyecto a: `C:\xampp\htdocs\`
2. La estructura debe quedar así:
   ```
   C:\xampp\htdocs\
   ├── inicio.html
   ├── formulario_pacientes.html
   ├── formulario_usuarios.html
   ├── registro_pacientes.php
   ├── registro_usuarios.php
   └── README.md
   ```

#### PASO 4: Probar el Sistema
1. Abrir navegador web
2. Ir a: `http://localhost/inicio.html`
3. **¡IMPORTANTE!** No usar `file://` - debe ser `http://localhost/`

---
**Conexión HTML-PHP explicada en código:**
```html
<!-- HTML -->
<form action="registro_pacientes.php" method="POST">
    <input name="nombre" type="text">
</form>
```
```php
// PHP
$nombre = $_POST['nombre']; // Conexión directa
```
## 🧪 CASOS DE PRUEBA SUGERIDOS

### CASO 1: Registro Exitoso de Paciente
```
Nombre: Carlos Eduardo
Apellido: Rodríguez Soto
Identificación: 15.678.234-5
Sexo: Masculino
Dirección: Pedro de Valdivia 456, Providencia
Teléfono: +56 9 8765 4321
Correo: carlos.rodriguez@gmail.com
Motivo: Fractura en tobillo derecho por accidente deportivo
```

### CASO 2: Registro Exitoso de Personal
```
Usuario: SECRE01 (se convierte automáticamente a mayúsculas)
Nombre: Ana María Pérez Contreras
Clave: clave12345 (se convierte automáticamente a minúsculas)
Confirmar Clave: clave12345
Tipo: Secretaria
Email: secre01@clinicabienestar.cl
```

### CASO 3: Errores de Validación (Para probar validaciones)
```
Usuario: administrador123 (ERROR: más de 10 caracteres)
Clave: CLAVE123 (ERROR: debe ser minúsculas)
Email: usuario@gmail.com (ERROR: debe ser @clinicabienestar.cl)
```

---

## 📁 ARCHIVOS GENERADOS AUTOMÁTICAMENTE

Durante las pruebas se crearán automáticamente:
- `pacientes_traumatologia.txt` - Datos de pacientes registrados
- `personal_administrativo.txt` - Datos de personal registrado
- `logs_registro.txt` - Log de auditoría

**Estos archivos se pueden abrir con cualquier editor de texto para verificar que los datos se guardan correctamente.**

---

## 🚨 SOLUCIÓN DE PROBLEMAS COMUNES

### Problema: "Esta página no se puede mostrar"
**Solución:** Verificar que Apache esté ejecutándose en XAMPP

### Problema: Formulario no envía datos
**Solución:** Asegurarse de acceder via `http://localhost/` no `file://`

### Problema: Errores PHP
**Solución:** Verificar que todos los archivos estén en `C:\xampp\htdocs\`