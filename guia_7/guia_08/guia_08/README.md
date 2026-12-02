# Guía 08 - Arquitectura MVC y POO en PHP 8.x

Proyecto de la Guía de Aprendizaje 08 del programa Análisis y Desarrollo de Software (ADSO) del SENA.
Aplica el patrón Modelo-Vista-Controlador con Programación Orientada a Objetos, PDO y validación en
doble capa (cliente y servidor).

**Aprendiz:** _(su nombre)_
**Ficha:** _(número de ficha)_

## Contenido

| Actividad | Archivos |
|---|---|
| 3.3.1 Ejercicio 1: Controlador y validación del servidor | `controllers/UsuarioController.php` |
| 3.3.2 Ejercicio 2: Modelo con PDO y consultas preparadas | `models/UsuarioModel.php`, `config/Conexion.php` |
| 3.3.3 Ejercicio 3: Vista con primer filtro en JavaScript | `views/formulario_busqueda.php` |
| 3.4.1 Taller: estructura de carpetas MVC | Todo el proyecto |
| 3.4.2 Reto: registro de empresas clientes de Girardot | `controllers/EmpresaController.php`, `models/EmpresaModel.php`, `views/empresas/formulario.php` |

## Estructura de carpetas

```
mvc_guia_08/
├── config/
│   └── Conexion.php              # Conexión PDO (única para todo el proyecto)
├── controllers/
│   ├── UsuarioController.php     # Segundo filtro: valida el ID con filter_var
│   └── EmpresaController.php     # Segundo filtro: valida el registro con filter_var
├── models/
│   ├── UsuarioModel.php          # Consulta preparada de usuarios
│   └── EmpresaModel.php          # Inserción y consultas preparadas de empresas
├── views/
│   ├── inicio.php                # Menú principal
│   ├── formulario_busqueda.php   # Primer filtro: validación JavaScript
│   ├── usuario.php               # Resultado de la consulta
│   ├── error.php                 # Mensajes de error seguros
│   └── empresas/
│       └── formulario.php        # Formulario y listado de empresas
├── public/
│   ├── index.php                 # Front Controller (única entrada)
│   └── .htaccess                 # Permite el acceso solo a esta carpeta
├── .htaccess                     # Bloquea el acceso directo al resto
├── database.sql                  # Base de datos, usuario y tablas
└── README.md
```

## Flujo de una petición

1. **Vista (primer filtro):** el usuario llena el formulario y JavaScript revisa los datos.
   Si algo está mal, muestra el error y no envía la petición.
2. **Front Controller:** `public/index.php` recibe la petición y, según `?action=`, llama al controlador.
3. **Controlador (segundo filtro):** vuelve a validar los datos con `filter_var()`. Si JavaScript fue
   desactivado o alterado, esta validación lo detiene.
4. **Modelo:** consulta o guarda en MySQL con sentencias preparadas PDO (`prepare`, `bindValue`, `execute`).
5. **Vista:** muestra el resultado escapando los datos con `htmlspecialchars()`.

## Rutas

| URL | Qué hace |
|---|---|
| `index.php` | Menú principal |
| `index.php?action=consulta` | Formulario de consulta de usuarios |
| `index.php?action=buscar` (POST) | Consulta el usuario por ID |
| `index.php?action=empresas` | Formulario y listado de empresas |
| `index.php?action=registrar` (POST) | Registra una empresa |
| Cualquier otra acción | Vuelve al menú principal |

## Medidas de seguridad

- `declare(strict_types=1);` en todos los archivos PHP.
- Validación en doble capa: JavaScript en la vista y `filter_var()` en el controlador.
- Sentencias preparadas PDO: los datos nunca se concatenan en el SQL (evita inyección SQL).
- `PDOException` capturada: el detalle técnico va al log del servidor (`error_log`) y el usuario
  solo ve un mensaje general.
- Usuario de base de datos `adso_user` con permisos mínimos (no se usa `root`).
- Salidas escapadas con `htmlspecialchars()` (evita XSS).
- Lista blanca de municipios en el registro de empresas.
- Solo la carpeta `public/` es accesible desde el navegador (archivos `.htaccess`).

## Instalación en XAMPP

1. Encienda **Apache** y **MySQL** en el XAMPP Control Panel.
2. Abra `http://localhost/phpmyadmin`, vaya a la pestaña **SQL**, pegue el contenido de
   `database.sql` y pulse **Continuar**.
3. Copie la carpeta `mvc_guia_08` dentro de `C:\xampp\htdocs\php\`.
4. Abra en el navegador: `http://localhost/php/mvc_guia_08/public/`

## Pruebas sugeridas

| Prueba | Resultado esperado |
|---|---|
| Consultar el ID `2` | Usuario encontrado: Pedro Pérez - Rol: Instructor |
| Consultar el ID `105` | Usuario encontrado: Laura Martínez - Rol: Aprendiz |
| Consultar el ID `99` | No existe un usuario con el ID 99 |
| Consultar el ID `-1` | Alerta de JavaScript (primer filtro) |
| Registrar una empresa válida | "Empresa registrada correctamente" y aparece en la tabla |
| Registrar el mismo NIT otra vez | "Ya existe una empresa registrada con ese NIT" |
| Apagar MySQL y consultar | "Error interno en la capa de datos." |
