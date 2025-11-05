<?php
include('conexion.php');
include('session_check.php');

// 🔄 Actualizar estado si se envía una acción
if (isset($_GET['accion']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $accion = $_GET['accion'] === 'habilitar' ? 'habilitado' : 'inhabilitado';
    $update = $conn->prepare("UPDATE usuarios SET estado = ? WHERE id_usuario = ?");
    $update->bind_param("si", $accion, $id);
    $update->execute();
    $update->close();
    header("Location: admin_usuarios.php");
    exit;
}

// 🔍 Obtener todos los usuarios
$resultado = $conn->query("SELECT id_usuario, nombre, correo, fecha_registro, estado FROM usuarios ORDER BY id_usuario DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administradores - Day-Fresh</title>
    <link rel="icon" type="image/png" href="logo.PNG">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin_usuarios.css">
</head>
<body>

<!-- 🎥 VIDEO DE FONDO -->
<video autoplay muted loop id="bg-video">
    <source src="Fondos/fondo.mp4" type="video/mp4">
</video>

<!-- 🌟 NAVBAR -->
<header>
    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="logo">
            <img src="day-fresh 4.png" alt="Logo">
        </div>
        <h1 class="mx-auto text-center">Administradores</h1>
        <ul class="d-flex list-unstyled mb-0">
            <li class="ms-3"><a href="mostrar_pedidos.php">Registro de pedidos</a></li>
            <li class="ms-3"><a href="nuevo.php">Nuevo Producto</a></li>
            <li class="ms-3"><a href="admin_usuarios.php" class="active">Administradores</a></li>
            <li class="ms-3">
                <form action="logout.php" method="POST" onsubmit="return confirmarLogout();">
                    <button type="submit" class="btn btn-danger btn-sm">Cerrar sesión</button>
                </form>
            </li>
        </ul>
    </nav>
</header>

<!-- 💼 CONTENIDO PRINCIPAL -->
<main class="container mt-5">
    <section class="tabla-seccion p-4 rounded">
        <h2 class="text-center mb-4">👤 Administradores Registrados</h2>

        <div class="tabla-contenedor">
            <table class="table table-bordered align-middle text-center bg-white">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Fecha de Registro</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $fila['id_usuario'] ?></td>
                            <td><?= htmlspecialchars($fila['nombre']) ?></td>
                            <td><?= htmlspecialchars($fila['correo']) ?></td>
                            <td><?= $fila['fecha_registro'] ?></td>
                            <td>
                                <?php if ($fila['estado'] == 'habilitado'): ?>
                                    <span class="badge bg-success">Habilitado</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inhabilitado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($fila['estado'] == 'habilitado'): ?>
                                    <a href="?accion=inhabilitar&id=<?= $fila['id_usuario'] ?>" class="btn btn-eliminar btn-sm">Inhabilitar</a>
                                <?php else: ?>
                                    <a href="?accion=habilitar&id=<?= $fila['id_usuario'] ?>" class="btn btn-toggle btn-sm">Habilitar</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- ⚓ FOOTER -->
<footer>
    <div class="footer-bottom">
        <p>&copy; 2019 - 2025 Day-Fresh. Todos los derechos reservados.</p>
    </div>
</footer>

<script>
function confirmarLogout() {
    return confirm("¿Seguro que deseas cerrar sesión?");
}
</script>

</body>
</html>

<?php $conn->close(); ?>
