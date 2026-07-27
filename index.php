<?php
require_once 'classes/Biblioteca.php';

// TODO: Instanciar la clase Biblioteca
$biblioteca = new Biblioteca();

// TODO: Manejar lógica de enrutamiento o acciones (GET/POST)

$action = $_GET['action'] ?? 'libros';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'guardar_libro') {
        $libro = new Libro(
            $_POST['titulo'],
            $_POST['autor'],
            $_POST['isbn'],
            (int)$_POST['cantidad'] 
        );
        $biblioteca->agregarLibro($libro);
        header('Location: index.php?action=libros'); 
        exit;
    }

    if ($action === 'actualizar_libro') {
        $biblioteca->editarLibro($_POST['id'], [
            'titulo'   => $_POST['titulo'],
            'autor'    => $_POST['autor'],
            'isbn'     => $_POST['isbn'],
            'cantidad' => (int)$_POST['cantidad']
        ]);
        header('Location: index.php?action=libros');
        exit;
    }

    if ($action === 'guardar_usuario') {
        $usuario = new Usuario($_POST['nombre'], $_POST['email'], $_POST['telefono']);
        $biblioteca->agregarUsuario($usuario);
        header('Location: index.php?action=usuarios');
        exit;
    }

    if ($action === 'actualizar_usuario') {
        $biblioteca->editarUsuario($_POST['id'], [
            'nombre'   => $_POST['nombre'],
            'email'    => $_POST['email'],
            'telefono' => $_POST['telefono']
        ]);
        header('Location: index.php?action=usuarios');
        exit;
    }

    if ($action === 'prestar') {
        $biblioteca->prestarLibro($_POST['libro_id'], $_POST['usuario_id']);
        header('Location: index.php?action=prestamos');
        exit;
    }
}

if ($action === 'eliminar_usuario' && isset($_GET['id'])) {
    $exito = $biblioteca->eliminarUsuario($_GET['id']);
    if (!$exito) {
        header('Location: index.php?action=usuarios&error=tiene_prestamos');
        exit;
    }
    header('Location: index.php?action=usuarios');
    exit;
}

if ($action === 'eliminar_usuario' && isset($_GET['id'])) {
    $biblioteca->eliminarUsuario($_GET['id']);
    header('Location: index.php?action=usuarios');
    exit;
}

if ($action === 'devolver' && isset($_GET['id'])) {
    $biblioteca->devolverLibro($_GET['id']);
    header('Location: index.php?action=prestamos');
    exit;
}

$libroAEditar = null;
if ($action === 'editar_libro' && isset($_GET['id'])) {
    $libroAEditar = $biblioteca->buscarLibro($_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Biblioteca</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { margin-bottom: 20px; background: #eee; padding: 10px; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; }
        .container { max-width: 800px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        .form-box input, .form-box select { display: block; margin-bottom: 8px; }
        .btn-danger { color: red; }
        .btn-edit { color: blue; }
    </style>
</head>
<body>
<div class="container">
    <h1>Biblioteca Mini-App</h1>

    <nav>
        <a href="index.php?action=libros">Libros</a>
        <a href="index.php?action=usuarios">Usuarios</a>
        <a href="index.php?action=prestamos">Préstamos</a>
    </nav>

    <div id="content">
            <!-- TODO: Mostrar contenido dinámico aquí dependiendo de la sección -->

    <?php if ($action === 'libros' || $action === 'editar_libro'): ?>

        <h2><?= $libroAEditar ? 'Editar Libro' : 'Agregar Libro' ?></h2>
        <div class="form-box">
            <!-- Si venimos de "editar", el action del form apunta a actualizar; si no, a guardar -->
            <form method="POST" action="index.php?action=<?= $libroAEditar ? 'actualizar_libro' : 'guardar_libro' ?>">
                <?php if ($libroAEditar): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($libroAEditar['id']) ?>">
                <?php endif; ?>
                <input type="text" name="titulo" placeholder="Título" required
                       value="<?= htmlspecialchars($libroAEditar['titulo'] ?? '') ?>">
                <input type="text" name="autor" placeholder="Autor" required
                       value="<?= htmlspecialchars($libroAEditar['autor'] ?? '') ?>">
                <input type="text" name="isbn" placeholder="ISBN" required
                       value="<?= htmlspecialchars($libroAEditar['isbn'] ?? '') ?>">
                <input type="number" name="cantidad" placeholder="Cantidad" min="0" required
                       value="<?= htmlspecialchars($libroAEditar['cantidad'] ?? 1) ?>">
                <button type="submit" class="btn btn-primary"><?= $libroAEditar ? 'Actualizar' : 'Agregar' ?></button>
            </form>
        </div>

        <h2>Listado de Libros</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Título</th><th>Autor</th><th>ISBN</th><th>Cantidad</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($biblioteca->obtenerLibros() as $libro): ?>
                <tr>
                    <td><?= htmlspecialchars($libro['id']) ?></td>
                    <td><?= htmlspecialchars($libro['titulo']) ?></td>
                    <td><?= htmlspecialchars($libro['autor']) ?></td>
                    <td><?= htmlspecialchars($libro['isbn']) ?></td>
                    <td><?= htmlspecialchars($libro['cantidad']) ?></td>
                    <td>
                        <a class="btn-edit" href="index.php?action=editar_libro&id=<?= $libro['id'] ?>">Editar</a>
                        <a class="btn-danger" href="index.php?action=eliminar_libro&id=<?= $libro['id'] ?>"
                           onclick="return confirm('¿Eliminar este libro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($action === 'usuarios' || $action === 'editar_usuario'):
        $usuarioAEditar = null;
        if ($action === 'editar_usuario' && isset($_GET['id'])) {
            foreach ($biblioteca->obtenerUsuarios() as $u) {
                if ($u['id'] == $_GET['id']) { $usuarioAEditar = $u; break; }
            }
        }
    ?>

        <h2><?= $usuarioAEditar ? 'Editar Usuario' : 'Agregar Usuario' ?></h2>
        <div class="form-box">
            <form method="POST" action="index.php?action=<?= $usuarioAEditar ? 'actualizar_usuario' : 'guardar_usuario' ?>">
                <?php if ($usuarioAEditar): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($usuarioAEditar['id']) ?>">
                <?php endif; ?>
                <input type="text" name="nombre" placeholder="Nombre" required
                       value="<?= htmlspecialchars($usuarioAEditar['nombre'] ?? '') ?>">
                <input type="email" name="email" placeholder="Email" required
                       value="<?= htmlspecialchars($usuarioAEditar['email'] ?? '') ?>">
                <input type="text" name="telefono" placeholder="Teléfono" required
                       value="<?= htmlspecialchars($usuarioAEditar['telefono'] ?? '') ?>">
                <button type="submit" class="btn btn-primary"><?= $usuarioAEditar ? 'Actualizar' : 'Agregar' ?></button>
            </form>
        </div>

        <h2>Listado de Usuarios</h2>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'tiene_prestamos'): ?>
        <p style="color: red;">No se puede eliminar: este usuario tiene historial de préstamos registrado.</p>        <?php endif; ?>
        <table>
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($biblioteca->obtenerUsuarios() as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['id']) ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td><?= htmlspecialchars($usuario['telefono']) ?></td>
                    <td>
                        <a class="btn-edit" href="index.php?action=editar_usuario&id=<?= $usuario['id'] ?>">Editar</a>
                        <a class="btn-danger" href="index.php?action=eliminar_usuario&id=<?= $usuario['id'] ?>"
                           onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($action === 'prestamos'): ?>

        <h2>Registrar Préstamo</h2>
        <div class="form-box">
            <form method="POST" action="index.php?action=prestar">
                <select name="libro_id" required>
                    <option value="">-- Selecciona un libro --</option>
                    <?php foreach ($biblioteca->obtenerLibros() as $libro): ?>
                        <?php if ($libro['cantidad'] > 0): ?>
                            <option value="<?= $libro['id'] ?>">
                                <?= htmlspecialchars($libro['titulo']) ?> (disponibles: <?= $libro['cantidad'] ?>)
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                <select name="usuario_id" required>
                    <option value="">-- Selecciona un usuario --</option>
                    <?php foreach ($biblioteca->obtenerUsuarios() as $usuario): ?>
                        <option value="<?= $usuario['id'] ?>"><?= htmlspecialchars($usuario['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Prestar</button>
            </form>
        </div>

        <h2>Préstamos Activos</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Libro</th><th>Usuario</th><th>Fecha Préstamo</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($biblioteca->obtenerPrestamosActivos() as $prestamo): ?>
                <tr>
                    <td><?= htmlspecialchars($prestamo['id']) ?></td>
                    <td><?= htmlspecialchars($prestamo['libro']) ?></td>
                    <td><?= htmlspecialchars($prestamo['usuario']) ?></td>
                    <td><?= htmlspecialchars($prestamo['fecha_prestamo']) ?></td>
                    <td>
                        <a class="btn-edit" href="index.php?action=devolver&id=<?= $prestamo['id'] ?>"
                           onclick="return confirm('¿Registrar devolución?')">Devolver</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

    </div>
</div>
</body>
</html>