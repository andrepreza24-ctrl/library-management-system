# Sistema de Gestión de Biblioteca

Mini-aplicación en PHP orientado a objetos (POO) con conexión PDO a MySQL, para gestionar libros, usuarios y préstamos de una biblioteca. Proyecto desarrollado como práctica del curso DPS104, implementando encapsulamiento, CRUD completo y transacciones de base de datos.

## Tecnologías utilizadas

- PHP 8.2
- MySQL 8.0
- PDO (PHP Data Objects) para la conexión a base de datos
- Docker y Docker Compose (entorno de ejecución, en lugar de XAMPP/WAMP)
- phpMyAdmin (administración visual de la base de datos)

## Requisitos previos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado y corriendo

## Instrucciones de instalación y configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/andrepreza24-ctrl/library-management-system.git
cd library-management-system
```

### 2. Levantar los contenedores

Este proyecto incluye un `docker-compose.yml` que crea 3 servicios: el servidor PHP/Apache, la base de datos MySQL, y phpMyAdmin.

```bash
docker compose up -d --build
```

La primera vez puede tardar unos minutos mientras descarga las imágenes y construye el contenedor de PHP con la extensión `pdo_mysql`.

### 3. Importar la base de datos

1. Abre `http://localhost:8081` en tu navegador (phpMyAdmin)
2. Inicia sesión con usuario `root` y contraseña `root`
3. Selecciona la base de datos `biblioteca` (ya se crea automáticamente)
4. Ve a la pestaña **Importar**
5. Selecciona el archivo `biblioteca.sql` de este repositorio
6. Haz clic en **Continuar / Go**

### 4. Acceder a la aplicación

Abre `http://localhost:8080` en tu navegador. Ya deberías ver la interfaz funcionando.

## Estructura del proyecto

```
library-management-system/
├── classes/
│   ├── Database.php    # Conexión PDO a MySQL
│   ├── Libro.php        # Modelo: representa un libro
│   ├── Usuario.php      # Modelo: representa un usuario
│   ├── Prestamo.php     # Modelo: representa un préstamo
│   └── Biblioteca.php   # Lógica de negocio y operaciones CRUD
├── index.php             # Interfaz web (formularios y listados)
├── biblioteca.sql        # Script de creación de la base de datos
├── docker-compose.yml    # Definición de los servicios (web, db, phpmyadmin)
├── Dockerfile             # Imagen personalizada de PHP con soporte pdo_mysql
└── README.md
```

## Funcionalidades implementadas

### Gestión de Libros
- Agregar nuevo libro (título, autor, ISBN, cantidad disponible)
- Editar información de un libro existente
- Eliminar un libro
- Listar todos los libros registrados

### Gestión de Usuarios
- Registrar nuevo usuario (nombre, email, teléfono)
- Editar información de un usuario
- Eliminar un usuario
- Listar todos los usuarios registrados

### Gestión de Préstamos
- Registrar un préstamo: selecciona un libro disponible y un usuario; se crea el registro en `prestamos` y se disminuye automáticamente la `cantidad` disponible del libro (operación realizada dentro de una **transacción**, para asegurar que ambos cambios ocurran juntos o ninguno)
- Registrar una devolución: actualiza el `estado` y la `fecha_devolucion` del préstamo, y aumenta nuevamente la `cantidad` disponible del libro (también dentro de una transacción)
- Listar préstamos activos (con `INNER JOIN` a las tablas `libros` y `usuarios` para mostrar el título del libro y el nombre del usuario en vez de solo sus IDs)

## Notas técnicas

- Todas las consultas SQL usan **sentencias preparadas** (`prepare` + parámetros con marcadores `:nombre`) para prevenir inyección SQL.
- Todos los datos mostrados en pantalla pasan por `htmlspecialchars()` para prevenir ataques XSS.
- Las operaciones de préstamo/devolución usan `beginTransaction()`, `commit()` y `rollBack()` para garantizar la consistencia de los datos entre las tablas `prestamos` y `libros`.